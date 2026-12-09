<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Core\Branches\Models\Branch;
use App\Core\Companies\Models\Company;
use App\Domain\Catalog\Models\Catalog;
use App\Domain\Catalog\Services\PublicCatalogCache;
use App\Domain\Locations\Models\City;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicStoreApiTest extends TestCase
{
    use RefreshDatabase;

    private function createPublicStore(array $companyOverrides = [], array $branchOverrides = []): Company
    {
        $city = City::query()->firstOrCreate(
            ['slug' => 'caracas'],
            ['name' => 'Caracas', 'is_active' => true]
        );

        $company = Company::query()->create(array_merge([
            'name' => 'Burger Express',
            'slug' => 'burger-express-'.Str::lower(Str::random(5)),
            'status' => 'active',
            'is_active' => true,
            'store_category' => 'Comida rápida',
            'store_description' => 'Las mejores hamburguesas artesanales.',
        ], $companyOverrides));

        Branch::query()->create(array_merge([
            'company_id' => $company->id,
            'uuid' => (string) Str::uuid(),
            'name' => 'Sede Principal',
            'city_id' => $city->id,
            'whatsapp_number' => '+584121234567',
            'status' => 'active',
        ], $branchOverrides));

        Catalog::query()->create([
            'company_id' => $company->id,
            'name' => 'Catálogo Principal',
            'slug' => 'principal',
            'is_default' => true,
            'is_active' => true,
        ]);

        PublicCatalogCache::bumpDirectory();

        return $company;
    }

    public function test_public_stores_endpoint_returns_active_stores_without_auth(): void
    {
        $activeStore = $this->createPublicStore([
            'name' => 'Donatello Pizza',
            'store_category' => 'Pizzería',
        ]);

        // Tienda inactiva no debe aparecer
        $this->createPublicStore([
            'name' => 'Tienda Inactiva',
            'is_active' => false,
            'store_category' => 'Postres',
        ]);

        $response = $this->getJson('/api/v1/public/stores');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $activeStore->id)
            ->assertJsonPath('data.0.name', 'Donatello Pizza')
            ->assertJsonPath('data.0.store_category', 'Pizzería')
            ->assertJsonPath('data.0.branch.city', 'Caracas')
            ->assertJsonPath('categories.0', 'Pizzería')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_public_stores_supports_search_and_category_filters(): void
    {
        $this->createPublicStore([
            'name' => 'Donatello Pizza',
            'store_category' => 'Pizzería',
            'store_description' => 'Pizza artesanal al horno de leña',
        ]);
        $this->createPublicStore([
            'name' => 'Dulce Tentación',
            'store_category' => 'Postres',
            'store_description' => 'Tortas y helados',
        ]);

        $this->getJson('/api/v1/public/stores?q=Pizza')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Donatello Pizza');

        $this->getJson('/api/v1/public/stores?category=Postres')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Dulce Tentación');
    }
}
