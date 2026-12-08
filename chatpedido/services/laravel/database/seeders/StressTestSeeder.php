<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StressTestSeeder extends Seeder
{
    public function run(): void
    {
        DB::disableQueryLog();

        $totalCompanies = 3000;
        $heavyCompanies = 5; // Tiendas con 5,000 productos cada una
        $now = now()->toDateTimeString();

        $this->command?->info("Insertando {$totalCompanies} tiendas, sucursales, catálogos y categorías...");

        $companyRows = [];
        for ($i = 1; $i <= $totalCompanies; $i++) {
            $companyRows[] = [
                'name' => "Tienda Stress {$i}",
                'slug' => "tienda-stress-{$i}",
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if (count($companyRows) === 1000) {
                DB::table('companies')->insert($companyRows);
                $companyRows = [];
            }
        }
        if ($companyRows !== []) {
            DB::table('companies')->insert($companyRows);
        }

        $companies = DB::table('companies')
            ->where('slug', 'like', 'tienda-stress-%')
            ->orderBy('id')
            ->pluck('id');

        $branchRows = [];
        $catalogRows = [];
        foreach ($companies as $idx => $companyId) {
            $num = $idx + 1;
            $branchRows[] = [
                'company_id' => $companyId,
                'name' => "Sucursal Principal {$num}",
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $catalogRows[] = [
                'company_id' => $companyId,
                'uuid' => (string) Str::uuid(),
                'name' => "Catálogo {$num}",
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if (count($branchRows) === 1000) {
                DB::table('branches')->insert($branchRows);
                DB::table('catalogs')->insert($catalogRows);
                $branchRows = [];
                $catalogRows = [];
            }
        }
        if ($branchRows !== []) {
            DB::table('branches')->insert($branchRows);
            DB::table('catalogs')->insert($catalogRows);
        }

        $catalogs = DB::table('catalogs')
            ->whereIn('company_id', $companies)
            ->orderBy('id')
            ->get(['id', 'company_id']);

        $categoryRows = [];
        foreach ($catalogs as $catalog) {
            for ($c = 1; $c <= 5; $c++) {
                $categoryRows[] = [
                    'company_id' => $catalog->company_id,
                    'catalog_id' => $catalog->id,
                    'name' => "Categoría {$c}",
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                if (count($categoryRows) === 1000) {
                    DB::table('catalog_categories')->insert($categoryRows);
                    $categoryRows = [];
                }
            }
        }
        if ($categoryRows !== []) {
            DB::table('catalog_categories')->insert($categoryRows);
        }

        $categoriesByCatalog = DB::table('catalog_categories')
            ->whereIn('company_id', $companies)
            ->get(['id', 'catalog_id'])
            ->groupBy('catalog_id');

        $this->command?->info('Insertando productos (~190,000 registros)...');

        $productRows = [];
        $totalProducts = 0;

        foreach ($catalogs as $idx => $catalog) {
            $catIds = $categoriesByCatalog[$catalog->id]->pluck('id')->all();
            $catCount = count($catIds);
            $countForStore = ($idx < $heavyCompanies) ? 5000 : 55;

            for ($p = 1; $p <= $countForStore; $p++) {
                $productRows[] = [
                    'company_id' => $catalog->company_id,
                    'catalog_id' => $catalog->id,
                    'catalog_category_id' => $catIds[$p % $catCount],
                    'uuid' => (string) Str::uuid(),
                    'name' => "Producto {$p}",
                    'price' => rand(100, 9999) / 100,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $totalProducts++;

                if (count($productRows) === 1000) {
                    DB::table('products')->insert($productRows);
                    $productRows = [];
                }
            }
        }
        if ($productRows !== []) {
            DB::table('products')->insert($productRows);
        }

        $this->command?->info("StressTestSeeder completado: {$totalCompanies} tiendas, {$totalProducts} productos.");
    }
}
