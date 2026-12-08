<?php

namespace App\Filament\Resources\Products\Pages;

use App\Domain\Catalog\Models\CatalogCategory;
use App\Domain\Catalog\Models\Product;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Support\CatalogSelect;
use App\Livewire\Concerns\HasInfiniteScroll;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;

class ListProducts extends ListRecords
{
    use HasInfiniteScroll;

    protected static string $resource = ProductResource::class;

    protected string $view = 'filament.resources.products.pages.list-products';

    public string $search = '';

    public string $categoryFilter = '';

    public string $availabilityFilter = '';

    public function updatedSearch(): void
    {
        $this->resetInfiniteScroll();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetInfiniteScroll();
    }

    public function updatedAvailabilityFilter(): void
    {
        $this->resetInfiniteScroll();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->categoryFilter = '';
        $this->availabilityFilter = '';

        $this->resetInfiniteScroll();
    }

    public function toggleAvailability(string $recordId): void
    {
        /** @var Product|null $product */
        $product = ProductResource::getEloquentQuery()->find($recordId);

        if (! $product || ! ProductResource::canEdit($product)) {
            return;
        }

        $product->is_available = ! $product->is_available;
        $product->save();

        Notification::make()
            ->title($product->is_available ? 'Producto marcado como disponible' : 'Producto marcado como no disponible')
            ->success()
            ->send();
    }

    public function deleteProductAction(): Action
    {
        return Action::make('deleteProduct')
            ->requiresConfirmation()
            ->color('danger')
            ->modalHeading('Borrar producto')
            ->modalDescription(fn (array $arguments): string => '¿Seguro que deseas borrar «' . ($arguments['name'] ?? 'este producto') . '»? Esta acción no se puede deshacer.')
            ->modalSubmitActionLabel('Sí, borrar')
            ->action(function (array $arguments): void {
                $recordId = $arguments['record'] ?? null;

                if ($recordId === null) {
                    return;
                }

                /** @var Product|null $product */
                $product = ProductResource::getEloquentQuery()->find($recordId);

                if (! $product || ! ProductResource::canDelete($product)) {
                    return;
                }

                $product->delete();

                Notification::make()
                    ->title('Producto eliminado')
                    ->success()
                    ->send();
            });
    }

    public function formatPrice(Product $product): string
    {
        return (string) Number::currency((float) $product->price, $product->company?->currency ?: 'USD');
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $isSuperAdmin = CatalogSelect::isSuperAdmin();

        $relations = [
            'company:id,currency',
            'category:id,name',
        ];

        if ($isSuperAdmin) {
            $relations[] = 'catalog.company:id,name';
        }

        $query = ProductResource::getEloquentQuery()->with($relations);

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search, $isSuperAdmin): void {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhereHas('category', function (Builder $categoryQuery) use ($search): void {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });

                if ($isSuperAdmin) {
                    $builder->orWhereHas('catalog.company', function (Builder $companyQuery) use ($search): void {
                        $companyQuery->where('name', 'like', "%{$search}%");
                    });
                }
            });
        }

        if ($this->categoryFilter !== '') {
            $query->where('catalog_category_id', $this->categoryFilter);
        }

        if ($this->availabilityFilter === '1') {
            $query->where('is_available', true);
        } elseif ($this->availabilityFilter === '0') {
            $query->where('is_available', false);
        }

        $query
            ->orderBy('sort_order')
            ->orderBy('name');

        $result = $this->paginateInfinite($query);

        $categories = CatalogSelect::scope(CatalogCategory::query())
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();

        return [
            'products' => $result['items'],
            'hasMore' => $result['hasMore'],
            'isSuperAdmin' => $isSuperAdmin,
            'categories' => $categories,
        ];
    }
}
