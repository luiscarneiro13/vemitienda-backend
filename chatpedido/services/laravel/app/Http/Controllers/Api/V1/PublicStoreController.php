<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Core\Companies\Models\Company;
use App\Domain\Catalog\Services\PublicCatalogCache;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\PublicStoreResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicStoreController extends Controller
{
    /**
     * Directorio público de tiendas activas con búsqueda, filtro por categoría y paginación.
     * No requiere autenticación.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $search = trim((string) ($filters['q'] ?? ''));
        $category = trim((string) ($filters['category'] ?? ''));
        $page = (int) ($filters['page'] ?? 1);
        $perPage = (int) ($filters['per_page'] ?? 12);
        $version = PublicCatalogCache::directoryVersion();

        $categories = Cache::remember(
            "public_directory:categories:v{$version}",
            now()->addMinutes(15),
            fn () => $this->publicStores()
                ->whereNotNull('store_category')
                ->where('store_category', '!=', '')
                ->distinct()
                ->orderBy('store_category')
                ->pluck('store_category')
                ->values()
                ->all()
        );

        $storesCacheKey = 'public_directory:api:stores:v'.$version.':'.sha1(json_encode([$search, $category, $page, $perPage]));
        $stores = Cache::remember(
            $storesCacheKey,
            now()->addMinutes(10),
            fn () => $this->publicStores()
                ->select(['id', 'name', 'slug', 'logo', 'store_category', 'store_description', 'cover_image_url'])
                ->with(['branches' => fn ($query) => $query->withoutTenancy()
                    ->select(['id', 'company_id', 'uuid', 'name', 'city_id'])
                    ->with('cityRecord:id,name')])
                ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                    ->where('name', 'like', '%'.$search.'%')
                    ->orWhere('store_category', 'like', '%'.$search.'%')
                    ->orWhere('store_description', 'like', '%'.$search.'%')))
                ->when($category !== '', fn (Builder $query) => $query->where('store_category', $category))
                ->orderBy('name')
                ->orderBy('id')
                ->paginate($perPage, ['*'], 'page', $page)
        );

        return response()->json([
            'data' => PublicStoreResource::collection($stores->items())->resolve($request),
            'categories' => array_values(is_array($categories) ? $categories : $categories->all()),
            'meta' => [
                'current_page' => $stores->currentPage(),
                'last_page' => $stores->lastPage(),
                'per_page' => $stores->perPage(),
                'total' => $stores->total(),
                'from' => $stores->firstItem(),
                'to' => $stores->lastItem(),
            ],
        ]);
    }

    private function publicStores(): Builder
    {
        return Company::query()
            ->where('is_active', true)
            ->where('status', 'active')
            ->whereHas('branches', fn (Builder $query) => $query->withoutTenancy(), '=', 1)
            ->whereHas('branches', fn (Builder $query) => $query->withoutTenancy()
                ->where('status', 'active')
                ->whereNotNull('uuid')
                ->whereNotNull('whatsapp_number')
                ->where('whatsapp_number', '!=', ''))
            ->whereHas('defaultCatalog', fn (Builder $query) => $query->withoutTenancy()->where('is_active', true));
    }
}
