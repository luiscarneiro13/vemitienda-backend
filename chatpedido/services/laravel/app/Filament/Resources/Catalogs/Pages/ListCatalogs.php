<?php

namespace App\Filament\Resources\Catalogs\Pages;

use App\Filament\Resources\Catalogs\CatalogResource;
use App\Filament\Support\CatalogSelect;
use App\Livewire\Concerns\HasInfiniteScroll;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListCatalogs extends ListRecords
{
    use HasInfiniteScroll;

    protected static string $resource = CatalogResource::class;

    protected string $view = 'filament.resources.catalogs.pages.list-catalogs';

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetInfiniteScroll();
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $isSuperAdmin = CatalogSelect::isSuperAdmin();

        $query = CatalogResource::getEloquentQuery()
            ->withCount(['categories', 'products']);

        if ($isSuperAdmin) {
            $query->with(['company:id,name']);
        }

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search, $isSuperAdmin): void {
                $builder->where('name', 'like', "%{$search}%");

                if ($isSuperAdmin) {
                    $builder->orWhereHas('company', function (Builder $companyQuery) use ($search): void {
                        $companyQuery->where('name', 'like', "%{$search}%");
                    });
                }
            });
        }

        $query
            ->orderByDesc('is_default')
            ->orderBy('name');

        $result = $this->paginateInfinite($query);

        return [
            'catalogs' => $result['items'],
            'hasMore' => $result['hasMore'],
            'isSuperAdmin' => $isSuperAdmin,
        ];
    }
}
