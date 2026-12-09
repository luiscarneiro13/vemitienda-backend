<?php

namespace App\Filament\Resources\PaymentMethods\Pages;

use App\Domain\Catalog\Models\PaymentMethod;
use App\Filament\Resources\PaymentMethods\PaymentMethodResource;
use App\Filament\Support\CatalogSelect;
use App\Livewire\Concerns\HasInfiniteScroll;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListPaymentMethods extends ListRecords
{
    use HasInfiniteScroll;

    protected static string $resource = PaymentMethodResource::class;

    protected string $view = 'filament.resources.payment-methods.pages.list-payment-methods';

    public string $search = '';

    public string $typeFilter = '';

    public string $statusFilter = '';

    public function updatedSearch(): void
    {
        $this->resetInfiniteScroll();
    }

    public function updatedTypeFilter(): void
    {
        $this->resetInfiniteScroll();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetInfiniteScroll();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->typeFilter = '';
        $this->statusFilter = '';

        $this->resetInfiniteScroll();
    }

    public function toggleActive(string $recordId): void
    {
        /** @var PaymentMethod|null $method */
        $method = PaymentMethodResource::getEloquentQuery()->find($recordId);

        if (! $method || ! PaymentMethodResource::canEdit($method)) {
            return;
        }

        $method->is_active = ! $method->is_active;
        $method->save();

        Notification::make()
            ->title($method->is_active ? 'Método de pago activado' : 'Método de pago desactivado')
            ->success()
            ->send();
    }

    public function deletePaymentMethodAction(): Action
    {
        return Action::make('deletePaymentMethod')
            ->requiresConfirmation()
            ->color('danger')
            ->modalHeading('Borrar método de pago')
            ->modalDescription(fn (array $arguments): string => '¿Seguro que deseas borrar «' . ($arguments['name'] ?? 'este método de pago') . '»? Esta acción no se puede deshacer.')
            ->modalSubmitActionLabel('Sí, borrar')
            ->action(function (array $arguments): void {
                $recordId = $arguments['record'] ?? null;

                if ($recordId === null) {
                    return;
                }

                /** @var PaymentMethod|null $method */
                $method = PaymentMethodResource::getEloquentQuery()->find($recordId);

                if (! $method || ! PaymentMethodResource::canDelete($method)) {
                    return;
                }

                $method->delete();

                Notification::make()
                    ->title('Método de pago eliminado')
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

        $query = PaymentMethodResource::getEloquentQuery();

        if ($isSuperAdmin) {
            $query->with(['company:id,name']);
        }

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search, $isSuperAdmin): void {
                $builder
                    ->where('label', 'like', "%{$search}%")
                    ->orWhere('currency', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");

                if ($isSuperAdmin) {
                    $builder->orWhereHas('company', function (Builder $companyQuery) use ($search): void {
                        $companyQuery->where('name', 'like', "%{$search}%");
                    });
                }
            });
        }

        if ($this->typeFilter !== '') {
            $query->where('type', $this->typeFilter);
        }

        if ($this->statusFilter === '1') {
            $query->where('is_active', true);
        } elseif ($this->statusFilter === '0') {
            $query->where('is_active', false);
        }

        $query
            ->orderBy('sort_order')
            ->orderBy('label');

        $result = $this->paginateInfinite($query);

        return [
            'paymentMethods' => $result['items'],
            'hasMore' => $result['hasMore'],
            'isSuperAdmin' => $isSuperAdmin,
            'types' => PaymentMethod::TYPES,
        ];
    }
}
