<?php

namespace Database\Seeders;

use App\Core\Branches\Models\Branch;
use App\Core\Companies\Models\Company;
use App\Core\Companies\Services\CompanySettingsManager;
use App\Domain\Catalog\Actions\EnsureDefaultCatalogAction;
use App\Domain\Catalog\Models\Catalog;
use App\Domain\Catalog\Models\CatalogCategory;
use App\Domain\Catalog\Models\PaymentMethod;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductOption;
use App\Domain\Catalog\Models\ProductOptionGroup;
use App\Domain\Catalog\Services\PublicCatalogCache;
use App\Domain\Locations\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DonatellosPizzaSeeder extends Seeder
{
    private const SLUG = 'donatellos-pizza';

    /** @var array<string, string|null> */
    private array $publishedAssets = [];

    public function run(): void
    {
        $logoPath = $this->publishAsset('logo-donatellos-pizza-cuadrado.png', self::SLUG.'/logo-donatellos-pizza-cuadrado.png');

        [$company, $branch] = DB::transaction(function () use ($logoPath): array {
            $city = City::query()->updateOrCreate(
                ['slug' => 'el-tigre'],
                [
                    'name' => 'El Tigre',
                    'state' => 'Anzoátegui',
                    'country' => 'VE',
                    'is_active' => true,
                ]
            );

            $company = Company::query()->updateOrCreate(
                ['slug' => self::SLUG],
                [
                    'name' => "Donatello's Pizza",
                    'currency' => 'USD',
                    'country' => 'VE',
                    'timezone' => 'America/Caracas',
                    'language' => 'es',
                    'store_category' => 'Pizzería',
                    'store_description' => '¡Prepárate para la aventura con un sabor único!',
                    'logo' => $logoPath,
                    'cover_image_url' => $logoPath,
                    'status' => 'active',
                    'is_active' => true,
                ]
            );

            app(CompanySettingsManager::class)->setMany($company, [
                'primary_color' => '#2D1160',
                'secondary_color' => '#58B800',
                'template_id' => 'grid_2col',
                'show_search' => true,
                'show_featured_carousel' => true,
                'show_delivery_time' => true,
                'delivery_time_text' => '25-40 min',
            ], 'catalog');

            $branch = $this->syncBranch($company, $city);
            $catalog = app(EnsureDefaultCatalogAction::class)->execute($company);

            $this->purgeCatalogAndPayments($company, $catalog);
            $this->seedCatalog($catalog);
            $this->seedPaymentMethods($company);

            return [$company, $branch];
        });

        PublicCatalogCache::bumpCompany($company->id);
        PublicCatalogCache::bumpDirectory();

        $this->command?->info("Donatello's Pizza ({$branch->name}): /c/{$company->slug}/{$branch->uuid}");
    }

    private function syncBranch(Company $company, City $city): Branch
    {
        $attributes = [
            'name' => 'El Tigre',
            'city' => 'El Tigre',
            'city_id' => $city->id,
            'address' => 'El Tigre, Estado Anzoátegui',
            'whatsapp_number' => '584248807465',
            'is_main' => true,
            'status' => 'active',
            'timezone' => 'America/Caracas',
            'country' => 'VE',
        ];

        $branch = Branch::withoutTenancy()
            ->where('company_id', $company->id)
            ->orderBy('id')
            ->first();

        if ($branch instanceof Branch) {
            $branch->fill($attributes);
            $branch->save();

            return $branch;
        }

        return Branch::withoutTenancy()->create([
            'company_id' => $company->id,
            ...$attributes,
        ]);
    }

    private function purgeCatalogAndPayments(Company $company, Catalog $catalog): void
    {
        ProductOption::withoutTenancy()->where('company_id', $company->id)->delete();
        ProductOptionGroup::withoutTenancy()->where('company_id', $company->id)->delete();
        Product::withoutTenancy()->where('catalog_id', $catalog->id)->delete();
        CatalogCategory::withoutTenancy()->where('catalog_id', $catalog->id)->delete();
        PaymentMethod::withoutTenancy()->where('company_id', $company->id)->delete();
    }

    private function seedCatalog(Catalog $catalog): void
    {
        $specialtiesCategory = $this->createCategory($catalog, 'Especialidad de la Casa', '🍕', 1);
        $mainMenuCategory = $this->createCategory($catalog, 'Carta Principal', '🍕', 2);
        $pastichoCategory = $this->createCategory($catalog, 'Pasticho', '🍝', 3);
        $frappeCategory = $this->createCategory($catalog, 'Batidos Frappé', '🥤', 4);
        $drinksCategory = $this->createCategory($catalog, 'Bebidas', '🧊', 5);

        $specialties = [
            [
                'name' => "Donatello's",
                'description' => 'Salsa, queso mozzarella, cebolla, aceitunas y salchichón',
                'prices' => [10.00, 14.00, 19.00],
                'image' => 'especialidad-donatellos.webp',
                'removals' => ['Sin cebolla', 'Sin aceitunas', 'Sin salchichón'],
            ],
            [
                'name' => 'Michelangelo',
                'description' => 'Salsa, queso mozzarella, tomate, cebolla, jamón, pepperoni, pimentón y maíz',
                'prices' => [10.00, 14.00, 19.00],
                'image' => 'especialidad-michelangelo.webp',
                'removals' => ['Sin tomate', 'Sin cebolla', 'Sin jamón', 'Sin pepperoni', 'Sin pimentón', 'Sin maíz'],
            ],
            [
                'name' => 'Raphael',
                'description' => 'Salsa, queso mozzarella, jamón, pollo crispy, chorizo, pimentón y maíz',
                'prices' => [10.00, 14.00, 19.00],
                'image' => 'especialidad-raphael.webp',
                'removals' => ['Sin jamón', 'Sin pollo crispy', 'Sin chorizo', 'Sin pimentón', 'Sin maíz'],
            ],
            [
                'name' => 'Leonardo',
                'description' => 'Salsa, queso mozzarella, jamón, tocineta, chorizo, pepperoni y maíz',
                'prices' => [10.00, 14.00, 19.00],
                'image' => 'especialidad-leonardo.webp',
                'removals' => ['Sin jamón', 'Sin tocineta', 'Sin chorizo', 'Sin pepperoni', 'Sin maíz'],
            ],
        ];

        foreach ($specialties as $index => $pizza) {
            $product = $this->createProduct(
                catalog: $catalog,
                category: $specialtiesCategory,
                name: $pizza['name'],
                description: $pizza['description'],
                price: $pizza['prices'][0],
                sortOrder: $index + 1,
                imageFile: $pizza['image'],
                isFeatured: true,
            );

            $this->attachPizzaOptions($product, $pizza['prices'], $pizza['removals']);
        }

        $mainPizzas = [
            [
                'name' => 'Margarita',
                'description' => 'Salsa, queso mozzarella',
                'prices' => [5.00, 7.00, 10.00],
                'image' => 'pizza-margarita.webp',
                'removals' => ['Sin salsa'],
            ],
            [
                'name' => 'Tradicional',
                'description' => 'Salsa, queso mozzarella, jamón y maíz',
                'prices' => [6.00, 10.00, 13.00],
                'image' => 'pizza-tradicional.webp',
                'removals' => ['Sin jamón', 'Sin maíz'],
            ],
            [
                'name' => 'Vegetariana',
                'description' => 'Salsa, queso mozzarella, pimentón, aceitunas negras, champiñones, tomate y cebolla',
                'prices' => [7.00, 10.00, 14.00],
                'image' => 'pizza-vegetariana.webp',
                'removals' => ['Sin pimentón', 'Sin aceitunas negras', 'Sin champiñones', 'Sin tomate', 'Sin cebolla'],
            ],
            [
                'name' => 'Hawaiana',
                'description' => 'Salsa, queso mozzarella, jamón y piña',
                'prices' => [6.00, 9.00, 11.00],
                'image' => 'pizza-hawaiana.webp',
                'removals' => ['Sin jamón', 'Sin piña'],
            ],
            [
                'name' => 'Pepperoni',
                'description' => 'Salsa, queso mozzarella, pepperoni',
                'prices' => [7.00, 10.00, 13.00],
                'image' => 'pizza-pepperoni.webp',
                'removals' => ['Sin pepperoni'],
            ],
            [
                'name' => 'Tocineta',
                'description' => 'Salsa, queso mozzarella, jamón, tocineta',
                'prices' => [7.00, 10.00, 15.00],
                'image' => 'pizza-tocineta.webp',
                'removals' => ['Sin jamón', 'Sin tocineta'],
            ],
            [
                'name' => 'Primavera',
                'description' => 'Salsa, queso mozzarella, tocineta, pimentón, maíz',
                'prices' => [7.00, 10.00, 15.00],
                'image' => 'pizza-primavera.webp',
                'removals' => ['Sin tocineta', 'Sin pimentón', 'Sin maíz'],
            ],
            [
                'name' => '4 Estaciones',
                'description' => '1/4 Margarita, 1/4 Hawaiana, 1/4 Pepperoni, 1/4 Tocineta',
                'prices' => [7.00, 10.00, 14.00],
                'image' => 'pizza-4-estaciones.webp',
                'removals' => ['Sin piña', 'Sin jamón', 'Sin pepperoni', 'Sin tocineta'],
            ],
            [
                'name' => 'Carnívora',
                'description' => 'Salsa, queso mozzarella, tocineta, jamón, chorizo',
                'prices' => [8.00, 12.00, 16.00],
                'image' => 'pizza-carnivora.webp',
                'removals' => ['Sin tocineta', 'Sin jamón', 'Sin chorizo'],
            ],
            [
                'name' => 'Llanera',
                'description' => 'Salsa, queso mozzarella, carne o pollo desmechado, tocineta, pimentón',
                'prices' => [8.00, 12.00, 15.00],
                'image' => 'pizza-llanera.webp',
                'removals' => ['Sin tocineta', 'Sin pimentón'],
                'protein_choice' => true,
            ],
            [
                'name' => '4 Quesos',
                'description' => 'Salsa, queso mozzarella, queso telita, queso cheddar, queso parmesano',
                'prices' => [7.00, 11.00, 14.00],
                'image' => 'pizza-4-quesos.webp',
                'removals' => ['Sin queso telita', 'Sin queso cheddar', 'Sin queso parmesano'],
            ],
            [
                'name' => 'Pollo Crispy',
                'description' => 'Salsa, queso mozzarella, jamón, pollo crispy',
                'prices' => [7.00, 10.00, 17.00],
                'image' => 'pizza-pollo-crispy.webp',
                'removals' => ['Sin jamón', 'Sin pollo crispy'],
            ],
        ];

        foreach ($mainPizzas as $index => $pizza) {
            $product = $this->createProduct(
                catalog: $catalog,
                category: $mainMenuCategory,
                name: $pizza['name'],
                description: $pizza['description'],
                price: $pizza['prices'][0],
                sortOrder: $index + 1,
                imageFile: $pizza['image'],
                isFeatured: false,
            );

            $this->attachPizzaOptions(
                product: $product,
                prices: $pizza['prices'],
                removals: $pizza['removals'],
                withProteinChoice: (bool) ($pizza['protein_choice'] ?? false),
            );
        }

        $this->createProduct(
            catalog: $catalog,
            category: $pastichoCategory,
            name: 'Pasticho',
            description: 'Salsa bechamel, boloñesa, jamón, queso mozzarella y queso parmesano',
            price: 8.00,
            sortOrder: 1,
            imageFile: 'pasticho.webp',
            isFeatured: false,
        );

        $frappes = [
            ['Batido Frappé de Durazno', 'Batido frappé natural sabor durazno', 'frappe-durazno.webp'],
            ['Batido Frappé de Mora', 'Batido frappé natural sabor mora', 'frappe-mora.webp'],
            ['Batido Frappé de Fresa', 'Batido frappé natural sabor fresa', 'frappe-fresa.webp'],
            ['Batido Frappé de Piña', 'Batido frappé natural sabor piña', 'frappe-pina.webp'],
            ['Batido Frappé de Guanábana', 'Batido frappé natural sabor guanábana', 'frappe-guanabana.webp'],
        ];

        foreach ($frappes as $index => [$name, $description, $imageFile]) {
            $this->createProduct(
                catalog: $catalog,
                category: $frappeCategory,
                name: $name,
                description: $description,
                price: 2.50,
                sortOrder: $index + 1,
                imageFile: $imageFile,
                isFeatured: false,
            );
        }

        $drinks = [
            ['Refresco 1 Litro', 'Botella 1 L', 2.00, 'refresco-1l.webp'],
            ['Refresco 1.5 Litros', 'Botella 1.5 L', 3.00, 'refresco-1-5l.webp'],
            ['Refresco 2 Litros', 'Botella 2 L', 4.00, 'refresco-2l.webp'],
            ['Agua', 'Botella individual', 1.50, 'agua-mineral.webp'],
        ];

        foreach ($drinks as $index => [$name, $description, $price, $imageFile]) {
            $this->createProduct(
                catalog: $catalog,
                category: $drinksCategory,
                name: $name,
                description: $description,
                price: $price,
                sortOrder: $index + 1,
                imageFile: $imageFile,
                isFeatured: false,
            );
        }
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $prices
     * @param  list<string>  $removals
     */
    private function attachPizzaOptions(
        Product $product,
        array $prices,
        array $removals,
        bool $withProteinChoice = false
    ): void {
        [$small, $medium, $large] = $prices;
        $sortOrder = 1;

        $this->createOptionGroup(
            product: $product,
            name: 'Tamaño',
            selectionType: 'single',
            isRequired: true,
            isRemoval: false,
            sortOrder: $sortOrder++,
            options: [
                ['name' => 'Pequeña', 'price' => 0.00],
                ['name' => 'Mediana', 'price' => round($medium - $small, 2)],
                ['name' => 'Grande', 'price' => round($large - $small, 2)],
            ],
        );

        if ($withProteinChoice) {
            $this->createOptionGroup(
                product: $product,
                name: 'Proteína',
                selectionType: 'single',
                isRequired: true,
                isRemoval: false,
                sortOrder: $sortOrder++,
                options: [
                    ['name' => 'Carne desmechada', 'price' => 0.00],
                    ['name' => 'Pollo desmechado', 'price' => 0.00],
                ],
            );
        }

        $this->createOptionGroup(
            product: $product,
            name: 'Caja (para llevar / delivery)',
            selectionType: 'single',
            isRequired: false,
            isRemoval: false,
            sortOrder: $sortOrder++,
            options: [
                ['name' => 'Caja Pequeña', 'price' => 0.25],
                ['name' => 'Caja Mediana', 'price' => 0.50],
                ['name' => 'Caja Grande', 'price' => 1.00],
            ],
        );

        if ($removals !== []) {
            $this->createOptionGroup(
                product: $product,
                name: 'Quitar ingredientes',
                selectionType: 'multiple',
                isRequired: false,
                isRemoval: true,
                sortOrder: $sortOrder++,
                options: array_map(
                    static fn (string $label): array => ['name' => $label, 'price' => 0.00],
                    $removals
                ),
            );
        }

        $this->createOptionGroup(
            product: $product,
            name: 'Extras',
            selectionType: 'multiple',
            isRequired: false,
            isRemoval: false,
            sortOrder: $sortOrder,
            options: $this->pizzaExtras(),
        );
    }

    /**
     * @return list<array{name: string, price: float}>
     */
    private function pizzaExtras(): array
    {
        return [
            ['name' => 'Salsa', 'price' => 0.50],
            ['name' => 'Cebolla', 'price' => 0.50],
            ['name' => 'Tomate', 'price' => 0.50],
            ['name' => 'Pimentón', 'price' => 0.50],
            ['name' => 'Maíz', 'price' => 1.00],
            ['name' => 'Champiñones', 'price' => 1.00],
            ['name' => 'Aceitunas negras', 'price' => 1.00],
            ['name' => 'Piña', 'price' => 1.00],
            ['name' => 'Tocineta', 'price' => 2.50],
            ['name' => 'Pepperoni', 'price' => 2.50],
            ['name' => 'Queso parmesano', 'price' => 2.50],
            ['name' => 'Carne mechada', 'price' => 3.00],
            ['name' => 'Pollo mechado', 'price' => 3.00],
            ['name' => 'Pollo crispy', 'price' => 3.00],
            ['name' => 'Topping de cerdo a la BBQ', 'price' => 3.00],
        ];
    }

    private function seedPaymentMethods(Company $company): void
    {
        PaymentMethod::withoutTenancy()->create([
            'company_id' => $company->id,
            'type' => 'pago_movil',
            'label' => 'Pago Móvil (BDV)',
            'currency' => 'VES',
            'details' => [
                'bank' => '0102 - Banco de Venezuela',
                'phone' => '04248285017',
                'document_id' => '19192146',
            ],
            'instructions' => 'Enviar capture del pago por WhatsApp al confirmar tu pedido.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        PaymentMethod::withoutTenancy()->create([
            'company_id' => $company->id,
            'type' => 'cash',
            'label' => 'Efectivo / Divisas',
            'currency' => 'USD',
            'details' => [],
            'instructions' => 'Indicar en la nota general si necesitas vuelto.',
            'sort_order' => 2,
            'is_active' => true,
        ]);
    }

    private function createCategory(Catalog $catalog, string $name, string $icon, int $sortOrder): CatalogCategory
    {
        $category = new CatalogCategory([
            'catalog_id' => $catalog->id,
            'name' => $name,
            'icon' => $icon,
            'sort_order' => $sortOrder,
            'is_active' => true,
        ]);
        $category->company_id = $catalog->company_id;
        $category->setRelation('catalog', $catalog);
        $category->save();

        return $category;
    }

    private function createProduct(
        Catalog $catalog,
        CatalogCategory $category,
        string $name,
        string $description,
        float $price,
        int $sortOrder,
        ?string $imageFile,
        bool $isFeatured
    ): Product {
        $imagePath = $imageFile !== null
            ? $this->publishAsset($imageFile, self::SLUG.'/products/'.$imageFile)
            : null;

        $product = new Product([
            'catalog_id' => $catalog->id,
            'catalog_category_id' => $category->id,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'image_path' => $imagePath,
            'image_url' => null,
            'is_active' => true,
            'is_available' => true,
            'is_featured' => $isFeatured,
            'sort_order' => $sortOrder,
        ]);
        $product->company_id = $catalog->company_id;
        $product->setRelation('catalog', $catalog);
        $product->setRelation('category', $category);
        $product->save();

        return $product;
    }

    /**
     * @param  list<array{name: string, price: float}>  $options
     */
    private function createOptionGroup(
        Product $product,
        string $name,
        string $selectionType,
        bool $isRequired,
        bool $isRemoval,
        int $sortOrder,
        array $options
    ): ProductOptionGroup {
        $group = new ProductOptionGroup([
            'product_id' => $product->id,
            'name' => $name,
            'selection_type' => $selectionType,
            'is_required' => $isRequired,
            'is_removal' => $isRemoval,
            'sort_order' => $sortOrder,
        ]);
        $group->company_id = $product->company_id;
        $group->setRelation('product', $product);
        $group->save();

        $now = now();
        $rows = [];

        foreach ($options as $index => $option) {
            $rows[] = [
                'company_id' => $product->company_id,
                'product_option_group_id' => $group->id,
                'name' => $option['name'],
                'price' => $option['price'],
                'is_active' => true,
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            ProductOption::withoutTenancy()->insert($rows);
        }

        return $group;
    }

    private function publishAsset(string $filename, string $destination): ?string
    {
        if (array_key_exists($destination, $this->publishedAssets)) {
            return $this->publishedAssets[$destination];
        }

        $source = database_path('seeders/assets/donatellos/'.$filename);

        if (! is_file($source)) {
            return $this->publishedAssets[$destination] = null;
        }

        $contents = file_get_contents($source);

        if ($contents === false) {
            return $this->publishedAssets[$destination] = null;
        }

        Storage::disk('public')->put($destination, $contents);

        return $this->publishedAssets[$destination] = $destination;
    }
}
