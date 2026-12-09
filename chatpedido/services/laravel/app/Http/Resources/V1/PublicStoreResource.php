<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use App\Core\Companies\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Recurso público de tienda para el directorio móvil/web.
 * Usa exclusivamente relaciones precargadas (cero consultas N+1).
 *
 * @mixin Company
 */
class PublicStoreResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $branch = $this->relationLoaded('branches') ? $this->branches->first() : null;
        $cityName = ($branch && $branch->relationLoaded('cityRecord'))
            ? $branch->cityRecord?->name
            : null;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'initials' => $this->initials(),
            'store_category' => $this->store_category,
            'store_description' => $this->store_description,
            'logo_url' => $this->absoluteUrl($this->logoUrl()),
            'cover_image_url' => $this->absoluteUrl($this->coverImageUrl()),
            'public_catalog_url' => $branch
                ? route('public.catalog.show', [
                    'companySlug' => $this->slug,
                    'branchUuid' => $branch->uuid,
                ])
                : null,
            'branch' => $branch ? [
                'uuid' => $branch->uuid,
                'name' => $branch->name,
                'city' => $cityName,
            ] : null,
        ];
    }

    private function absoluteUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return url($path);
    }
}
