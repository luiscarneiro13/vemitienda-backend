<?php

namespace Tests\Feature\Catalog;

use App\Core\Branches\Models\Branch;
use App\Core\Companies\Models\Company;
use App\Domain\Catalog\Models\Catalog;
use App\Domain\Catalog\Models\CatalogCategory;
use App\Domain\Catalog\Models\PaymentMethod;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Services\PublicCatalogCache;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PaymentMethodCatalogTest extends TestCase
{
    use RefreshDatabase;

    private const PAYMENT_METHOD_PERMISSIONS = [
        'ViewAny:PaymentMethod',
        'View:PaymentMethod',
        'Create:PaymentMethod',
        'Update:PaymentMethod',
        'Delete:PaymentMethod',
        'DeleteAny:PaymentMethod',
        'Restore:PaymentMethod',
        'ForceDelete:PaymentMethod',
        'ForceDeleteAny:PaymentMethod',
        'RestoreAny:PaymentMethod',
        'Replicate:PaymentMethod',
        'Reorder:PaymentMethod',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    /**
     * @return array{0: Company, 1: Branch, 2: Catalog}
     */
    private function makeStore(string $name = 'Tienda Pagos', string $slug = 'tienda-pagos'): array
    {
        $company = Company::factory()->create([
            'name' => $name,
            'slug' => $slug,
            'is_active' => true,
            'status' => 'active',
        ]);
        $branch = Branch::factory()->create([
            'company_id' => $company->id,
            'name' => 'Sucursal Principal',
            'whatsapp_number' => '584141111111',
            'status' => 'active',
        ]);
        $catalog = $company->defaultCatalog()->withoutTenancy()->first()
            ?? Catalog::factory()->create([
                'company_id' => $company->id,
                'is_default' => true,
                'is_active' => true,
            ]);
        $category = CatalogCategory::factory()->create([
            'catalog_id' => $catalog->id,
            'is_active' => true,
        ]);
        Product::factory()->create([
            'catalog_id' => $catalog->id,
            'catalog_category_id' => $category->id,
            'is_active' => true,
            'is_available' => true,
        ]);

        return [$company, $branch, $catalog];
    }

    private function payloadOf($response): array
    {
        return $response->original->getData()['payload'];
    }

    private function seedPaymentPermissions(): void
    {
        foreach (self::PAYMENT_METHOD_PERMISSIONS as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        Role::findOrCreate('super_admin', 'web')->syncPermissions(Permission::all());
        Role::findOrCreate('store_owner', 'web')->syncPermissions(self::PAYMENT_METHOD_PERMISSIONS);
    }

    private function makeStoreOwner(Company $company): User
    {
        $user = User::factory()->create([
            'company_id' => $company->id,
            'current_company_id' => $company->id,
        ]);
        $user->companies()->attach($company->id, ['role' => 'owner']);
        $user->assignRole('store_owner');

        return $user;
    }

    public function test_public_catalog_exposes_active_ordered_payment_methods_isolated_by_tenant(): void
    {
        [$companyA, $branchA] = $this->makeStore('Tienda A', 'tienda-a');
        [$companyB] = $this->makeStore('Tienda B', 'tienda-b');

        $second = PaymentMethod::factory()->create([
            'company_id' => $companyA->id,
            'type' => 'zelle',
            'label' => 'Zelle Empresarial',
            'currency' => 'USD',
            'details' => [
                'email_or_phone' => 'pagos@tiendaa.com',
                'holder' => 'Tienda A LLC',
            ],
            'instructions' => 'Indicar número de pedido en el concepto',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $first = PaymentMethod::factory()->create([
            'company_id' => $companyA->id,
            'type' => 'pago_movil',
            'label' => 'Pago Móvil Banesco',
            'currency' => 'VES',
            'details' => [
                'bank' => 'Banesco',
                'phone' => '04141234567',
                'document_id' => 'J-12345678-9',
                'holder' => 'Tienda A C.A.',
            ],
            'instructions' => 'Enviar capture por WhatsApp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Método inactivo de la misma tienda: no debe aparecer
        PaymentMethod::factory()->create([
            'company_id' => $companyA->id,
            'type' => 'binance',
            'label' => 'Binance Inactivo',
            'sort_order' => 0,
            'is_active' => false,
        ]);

        // Método activo de otra tienda: no debe filtrarse (aislamiento multi-tenant)
        PaymentMethod::factory()->create([
            'company_id' => $companyB->id,
            'type' => 'pago_movil',
            'label' => 'Pago Móvil Tienda B',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->get("/c/{$companyA->slug}/{$branchA->uuid}");

        $response->assertOk();

        $methods = $this->payloadOf($response)['payment_methods'];

        $this->assertCount(2, $methods);
        $this->assertSame([$first->id, $second->id], array_column($methods, 'id'));

        $this->assertSame([
            'id' => $first->id,
            'type' => 'pago_movil',
            'type_label' => 'Pago Móvil',
            'label' => 'Pago Móvil Banesco',
            'currency' => 'VES',
            'instructions' => 'Enviar capture por WhatsApp',
            'fields' => [
                ['label' => 'Banco', 'value' => 'Banesco', 'copyable' => true],
                ['label' => 'Teléfono', 'value' => '04141234567', 'copyable' => true],
                ['label' => 'Cédula / RIF', 'value' => 'J-12345678-9', 'copyable' => true],
                ['label' => 'Titular', 'value' => 'Tienda A C.A.', 'copyable' => true],
            ],
            'copy_all_text' => "Pago Móvil Banesco\nBanco: Banesco\nTeléfono: 04141234567\nCédula / RIF: J-12345678-9\nTitular: Tienda A C.A.",
        ], $methods[0]);

        $this->assertSame('Zelle Empresarial', $methods[1]['label']);
        $this->assertSame('Zelle', $methods[1]['type_label']);
    }

    public function test_formatted_fields_and_copy_all_text_by_payment_type(): void
    {
        $pagoMovil = new PaymentMethod([
            'type' => 'pago_movil',
            'label' => 'Pago Móvil Mercantil',
            'details' => [
                'bank' => ' Mercantil ',
                'phone' => '04129998877',
                'document_id' => '   ',
                'holder' => 'Comercio Demo',
            ],
        ]);

        $this->assertSame([
            ['label' => 'Banco', 'value' => 'Mercantil', 'copyable' => true],
            ['label' => 'Teléfono', 'value' => '04129998877', 'copyable' => true],
            ['label' => 'Titular', 'value' => 'Comercio Demo', 'copyable' => true],
        ], $pagoMovil->formattedFields());
        $this->assertSame(
            "Pago Móvil Mercantil\nBanco: Mercantil\nTeléfono: 04129998877\nTitular: Comercio Demo",
            $pagoMovil->copyAllText()
        );

        $zelle = new PaymentMethod([
            'type' => 'zelle',
            'label' => 'Zelle',
            'details' => [
                'email_or_phone' => 'zelle@demo.com',
                'holder' => 'Demo Corp',
            ],
        ]);

        $this->assertSame([
            ['label' => 'Correo / Teléfono', 'value' => 'zelle@demo.com', 'copyable' => true],
            ['label' => 'Titular', 'value' => 'Demo Corp', 'copyable' => true],
        ], $zelle->formattedFields());
        $this->assertSame(
            "Zelle\nCorreo / Teléfono: zelle@demo.com\nTitular: Demo Corp",
            $zelle->copyAllText()
        );

        $binance = new PaymentMethod([
            'type' => 'binance',
            'label' => 'Binance Pay',
            'details' => [
                'pay_id' => '123456789',
                'email' => 'crypto@demo.com',
                'alias' => 'demo_shop',
            ],
        ]);

        $this->assertSame([
            ['label' => 'Binance / Pay ID', 'value' => '123456789', 'copyable' => true],
            ['label' => 'Correo', 'value' => 'crypto@demo.com', 'copyable' => true],
            ['label' => 'Alias', 'value' => 'demo_shop', 'copyable' => true],
        ], $binance->formattedFields());
        $this->assertSame(
            "Binance Pay\nBinance / Pay ID: 123456789\nCorreo: crypto@demo.com\nAlias: demo_shop",
            $binance->copyAllText()
        );

        $cash = new PaymentMethod([
            'type' => 'cash',
            'label' => 'Efectivo',
            'details' => ['bank' => 'Ignorado'],
        ]);
        $pos = new PaymentMethod([
            'type' => 'pos',
            'label' => 'Punto de Venta',
            'details' => ['bank' => 'Ignorado'],
        ]);

        $this->assertSame([], $cash->formattedFields());
        $this->assertSame('', $cash->copyAllText());
        $this->assertSame([], $pos->formattedFields());
        $this->assertSame('', $pos->copyAllText());

        $other = new PaymentMethod([
            'type' => 'other',
            'label' => 'Wally Tech',
            'details' => [
                'custom_fields' => [
                    ['label' => 'Usuario', 'value' => '@wallydemo'],
                    ['label' => '', 'value' => 'Ignorar sin etiqueta'],
                    ['label' => 'Teléfono', 'value' => '  '],
                    ['label' => 'Correo', 'value' => 'wally@demo.com'],
                ],
            ],
        ]);

        $this->assertSame([
            ['label' => 'Usuario', 'value' => '@wallydemo', 'copyable' => true],
            ['label' => 'Correo', 'value' => 'wally@demo.com', 'copyable' => true],
        ], $other->formattedFields());
        $this->assertSame(
            "Wally Tech\nUsuario: @wallydemo\nCorreo: wally@demo.com",
            $other->copyAllText()
        );
    }

    public function test_saving_and_deleting_payment_method_invalidates_public_catalog_cache(): void
    {
        [$company, $branch] = $this->makeStore('Tienda Cache', 'tienda-cache');

        $initialResponse = $this->get("/c/{$company->slug}/{$branch->uuid}");
        $initialResponse->assertOk();
        $this->assertCount(0, $this->payloadOf($initialResponse)['payment_methods']);

        $versionBeforeCreate = PublicCatalogCache::companyVersion((int) $company->id);

        $method = PaymentMethod::factory()->create([
            'company_id' => $company->id,
            'type' => 'zelle',
            'label' => 'Zelle Inicial',
            'is_active' => true,
        ]);

        $versionAfterCreate = PublicCatalogCache::companyVersion((int) $company->id);
        $this->assertGreaterThan($versionBeforeCreate, $versionAfterCreate);

        $afterCreateResponse = $this->get("/c/{$company->slug}/{$branch->uuid}");
        $this->assertSame(['Zelle Inicial'], array_column($this->payloadOf($afterCreateResponse)['payment_methods'], 'label'));

        $method->update(['label' => 'Zelle Actualizado']);
        $versionAfterUpdate = PublicCatalogCache::companyVersion((int) $company->id);
        $this->assertGreaterThan($versionAfterCreate, $versionAfterUpdate);

        $afterUpdateResponse = $this->get("/c/{$company->slug}/{$branch->uuid}");
        $this->assertSame(['Zelle Actualizado'], array_column($this->payloadOf($afterUpdateResponse)['payment_methods'], 'label'));

        $method->delete();
        $versionAfterDelete = PublicCatalogCache::companyVersion((int) $company->id);
        $this->assertGreaterThan($versionAfterUpdate, $versionAfterDelete);

        $afterDeleteResponse = $this->get("/c/{$company->slug}/{$branch->uuid}");
        $this->assertCount(0, $this->payloadOf($afterDeleteResponse)['payment_methods']);
    }

    public function test_payment_method_policy_enforces_tenant_isolation_and_blocks_super_admin(): void
    {
        $this->seedPaymentPermissions();

        $ownCompany = Company::factory()->create();
        $foreignCompany = Company::factory()->create();

        $ownMethod = PaymentMethod::factory()->create(['company_id' => $ownCompany->id]);
        $foreignMethod = PaymentMethod::factory()->create(['company_id' => $foreignCompany->id]);

        $owner = $this->makeStoreOwner($ownCompany);
        $this->actingAs($owner);

        $this->assertTrue(Gate::allows('viewAny', PaymentMethod::class));
        $this->assertTrue(Gate::allows('create', PaymentMethod::class));
        $this->assertTrue(Gate::allows('reorder', PaymentMethod::class));
        $this->assertTrue(Gate::allows('view', $ownMethod));
        $this->assertTrue(Gate::allows('update', $ownMethod));
        $this->assertTrue(Gate::allows('delete', $ownMethod));

        $this->assertFalse(Gate::allows('view', $foreignMethod));
        $this->assertFalse(Gate::allows('update', $foreignMethod));
        $this->assertFalse(Gate::allows('delete', $foreignMethod));

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('super_admin');
        $this->actingAs($superAdmin);

        $this->assertFalse(Gate::allows('viewAny', PaymentMethod::class));
        $this->assertFalse(Gate::allows('create', PaymentMethod::class));
        $this->assertFalse(Gate::allows('view', $ownMethod));
        $this->assertFalse(Gate::allows('update', $ownMethod));
        $this->assertFalse(Gate::allows('delete', $ownMethod));
    }
}
