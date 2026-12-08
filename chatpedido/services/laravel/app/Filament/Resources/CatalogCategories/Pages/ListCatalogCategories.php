<?php

namespace App\Filament\Resources\CatalogCategories\Pages;

use App\Domain\Catalog\Models\CatalogCategory;
use App\Filament\Resources\CatalogCategories\CatalogCategoryResource;
use App\Filament\Support\CatalogSelect;
use App\Livewire\Concerns\HasInfiniteScroll;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListCatalogCategories extends ListRecords
{
    use HasInfiniteScroll;

    protected static string $resource = CatalogCategoryResource::class;

    protected string $view = 'filament.resources.catalog-categories.pages.list-catalog-categories';

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetInfiniteScroll();
    }

    public function deleteCategoryAction(): Action
    {
        return Action::make('deleteCategory')
            ->requiresConfirmation()
            ->color('danger')
            ->modalHeading('Borrar categoría')
            ->modalDescription(fn (array $arguments): string => '¿Seguro que deseas borrar «' . ($arguments['name'] ?? 'esta categoría') . '»? Esta acción no se puede deshacer.')
            ->modalSubmitActionLabel('Sí, borrar')
            ->action(function (array $arguments): void {
                $recordId = $arguments['record'] ?? null;

                if ($recordId === null) {
                    return;
                }

                /** @var CatalogCategory|null $category */
                $category = CatalogCategoryResource::getEloquentQuery()
                    ->withCount([
                        'products' => fn (Builder $query): Builder => $query->withoutTenancy(),
                    ])
                    ->find($recordId);

                if (! $category || ! CatalogCategoryResource::canDelete($category)) {
                    return;
                }

                if (($category->products_count ?? 0) > 0) {
                    Notification::make()
                        ->title('No se puede borrar una categoría con productos asociados')
                        ->warning()
                        ->send();

                    return;
                }

                $category->delete();

                Notification::make()
                    ->title('Categoría eliminada')
                    ->success()
                    ->send();
            });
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

        $query = CatalogCategoryResource::getEloquentQuery()
            ->withCount([
                'products' => fn (Builder $query): Builder => $query->withoutTenancy(),
            ]);

        if ($isSuperAdmin) {
            $query->with(['catalog.company:id,name']);
        }

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search, $isSuperAdmin): void {
                $builder->where('name', 'like', "%{$search}%");

                if ($isSuperAdmin) {
                    $builder->orWhereHas('catalog.company', function (Builder $companyQuery) use ($search): void {
                        $companyQuery->where('name', 'like', "%{$search}%");
                    });
                }
            });
        }

        $query
            ->orderBy('sort_order')
            ->orderBy('name');

        $result = $this->paginateInfinite($query);

        return [
            'categories' => $result['items'],
            'hasMore' => $result['hasMore'],
            'isSuperAdmin' => $isSuperAdmin,
        ];
    }
}
