<?php

namespace App\Filament\Pages;

use App\Core\Companies\Models\Company;
use App\Core\Companies\Services\CompanySettingsManager;
use App\Domain\Catalog\Services\PublicCatalogCache;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class CatalogTemplates extends Page
{
    public const VALID_TEMPLATES = [
        'grid_2col',
        'compact_list',
        'editorial_cards',
        'inline_selector',
        'flash_deals',
        'dark_midnight',
        'combo_wizard',
        'family_combos',
        'brand_directory',
        'healthy_macros',
    ];

    protected string $view = 'filament.pages.catalog-templates';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Catálogo';

    protected static ?string $navigationLabel = 'Plantillas';

    protected static ?string $title = 'Plantillas del Catálogo';

    protected static ?int $navigationSort = 5;

    public string $selectedTemplate = 'grid_2col';

    public ?string $previewUrl = null;

    public ?Company $activeCompany = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user?->hasAnyRole(['super_admin', 'store_owner', 'store_admin']) ?? false;
    }

    public function mount(): void
    {
        $this->activeCompany = tenant()->company() ?? Company::query()->first();

        if (! $this->activeCompany) {
            Notification::make()
                ->title('No hay una tienda activa')
                ->body('Debes tener al menos una tienda registrada para elegir una plantilla de catálogo.')
                ->warning()
                ->send();

            return;
        }

        $branch = $this->activeCompany->branches()->withoutTenancy()->first();
        if ($branch && $this->activeCompany->slug && $branch->uuid) {
            $this->previewUrl = route('public.catalog.show', [
                'companySlug' => $this->activeCompany->slug,
                'branchUuid' => $branch->uuid,
            ]);
        }

        $settings = app(CompanySettingsManager::class)->group($this->activeCompany, 'catalog');
        $template = (string) ($settings['catalog.template_id'] ?? $settings['template_id'] ?? 'grid_2col');
        $this->selectedTemplate = in_array($template, self::VALID_TEMPLATES, true) ? $template : 'grid_2col';
    }

    public function selectTemplate(string $templateId): void
    {
        if (! in_array($templateId, self::VALID_TEMPLATES, true)) {
            return;
        }

        $this->selectedTemplate = $templateId;
    }

    public function save(): void
    {
        if (! $this->activeCompany) {
            return;
        }

        if (! in_array($this->selectedTemplate, self::VALID_TEMPLATES, true)) {
            Notification::make()
                ->title('Plantilla no válida')
                ->body('Selecciona una de las plantillas disponibles antes de guardar.')
                ->danger()
                ->send();

            return;
        }

        app(CompanySettingsManager::class)->setMany(
            $this->activeCompany,
            ['catalog.template_id' => $this->selectedTemplate],
            'catalog',
        );

        PublicCatalogCache::bumpCompany((int) $this->activeCompany->id);

        Notification::make()
            ->title('Plantilla actualizada con éxito')
            ->body('La nueva plantilla ya está visible en el catálogo público.')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return array_filter([
            $this->previewUrl ? Action::make('preview')
                ->label('Ver demo en vivo')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url($this->previewUrl, shouldOpenInNewTab: true) : null,
            Action::make('save')
                ->label('Guardar plantilla')
                ->icon('heroicon-o-check')
                ->action('save'),
        ]);
    }
}
