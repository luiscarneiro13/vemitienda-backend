<?php

namespace App\Filament\Pages;

use App\Core\Companies\Models\Company;
use App\Core\Companies\Services\CompanySettingsManager;
use App\Domain\Catalog\Services\PublicCatalogCache;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class CatalogCustomization extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.catalog-customization';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPaintBrush;

    protected static string|UnitEnum|null $navigationGroup = 'Catálogo';

    protected static ?string $navigationLabel = 'Diseño';

    protected static ?string $title = 'Diseño del Catálogo';

    protected static ?int $navigationSort = 4;

    public ?array $data = [];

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
                ->body('Debes tener al menos una tienda registrada para personalizar su catálogo.')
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

        $this->form->fill([
            'primary_color' => $settings['catalog.primary_color'] ?? $settings['primary_color'] ?? '#a04100',
            'secondary_color' => $settings['catalog.secondary_color'] ?? $settings['secondary_color'] ?? '#b7131a',
            'show_search' => (bool) ($settings['catalog.show_search'] ?? $settings['show_search'] ?? true),
            'show_delivery_time' => (bool) ($settings['catalog.show_delivery_time'] ?? $settings['show_delivery_time'] ?? true),
            'delivery_time_text' => (string) ($settings['catalog.delivery_time_text'] ?? $settings['delivery_time_text'] ?? '15-25 min'),
            'show_free_shipping_bar' => (bool) ($settings['catalog.show_free_shipping_bar'] ?? $settings['show_free_shipping_bar'] ?? false),
            'free_shipping_threshold' => (float) ($settings['catalog.free_shipping_threshold'] ?? $settings['free_shipping_threshold'] ?? 20.00),
            'show_promo_banner' => (bool) ($settings['catalog.show_promo_banner'] ?? $settings['show_promo_banner'] ?? false),
            'promo_title' => (string) ($settings['catalog.promo_title'] ?? $settings['promo_title'] ?? '¡20% OFF en tu primera compra!'),
            'promo_subtitle' => (string) ($settings['catalog.promo_subtitle'] ?? $settings['promo_subtitle'] ?? 'Usa el cupón en WhatsApp al confirmar tu pedido'),
            'promo_code' => (string) ($settings['catalog.promo_code'] ?? $settings['promo_code'] ?? 'DELIVERY20'),
            'show_featured_carousel' => (bool) ($settings['catalog.show_featured_carousel'] ?? $settings['show_featured_carousel'] ?? true),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'md' => 12])
            ->components([
                // Fila 1 (12 cols): 3 tarjetas de módulos (4 + 4 + 4)
                Section::make('Banner Promocional y Cupones')
                    ->description('Destaca un aviso de oferta o cupón en la parte superior del catálogo.')
                    ->columnSpan(['default' => 1, 'md' => 4])
                    ->columns(1)
                    ->schema([
                        Toggle::make('show_promo_banner')
                            ->label('Activar banner promocional')
                            ->default(false)
                            ->live(),
                        TextInput::make('promo_code')
                            ->label('Código de cupón (opcional)')
                            ->placeholder('Ej: PROMO20, BIENVENIDO')
                            ->maxLength(30)
                            ->visible(fn (Get $get): bool => (bool) $get('show_promo_banner')),
                        TextInput::make('promo_title')
                            ->label('Título de la promoción')
                            ->placeholder('Ej: ¡20% OFF en tu primera compra!')
                            ->maxLength(100)
                            ->visible(fn (Get $get): bool => (bool) $get('show_promo_banner')),
                        TextInput::make('promo_subtitle')
                            ->label('Subtítulo o condiciones')
                            ->placeholder('Ej: Válido en pedidos superiores a $15 por WhatsApp')
                            ->maxLength(200)
                            ->visible(fn (Get $get): bool => (bool) $get('show_promo_banner')),
                    ]),

                Section::make('Envío Gratis')
                    ->description('Muestra una barra interactiva de progreso hacia una meta de compra.')
                    ->columnSpan(['default' => 1, 'md' => 4])
                    ->columns(1)
                    ->schema([
                        Toggle::make('show_free_shipping_bar')
                            ->label('Activar barra de envío gratis')
                            ->default(false)
                            ->live(),
                        TextInput::make('free_shipping_threshold')
                            ->label('Monto mínimo para envío gratis')
                            ->numeric()
                            ->minValue(1)
                            ->step(0.50)
                            ->visible(fn (Get $get): bool => (bool) $get('show_free_shipping_bar')),
                    ]),

                Section::make('Productos Destacados')
                    ->description('Muestra una fila horizontal de los platos marcados como "Destacados" en el catálogo.')
                    ->columnSpan(['default' => 1, 'md' => 4])
                    ->columns(1)
                    ->schema([
                        Toggle::make('show_featured_carousel')
                            ->label('Mostrar carrusel de productos destacados')
                            ->default(true),
                    ]),

                // Fila 2 (12 cols): Búsqueda y Tiempos (6) + Paleta de Colores (6)
                Section::make('Búsqueda y Tiempos de Entrega')
                    ->columnSpan(['default' => 1, 'md' => 6])
                    ->columns(1)
                    ->schema([
                        Toggle::make('show_search')
                            ->label('Activar barra de búsqueda')
                            ->helperText('Permite al cliente filtrar platos por nombre o ingredientes.')
                            ->default(true),
                        Toggle::make('show_delivery_time')
                            ->label('Mostrar tiempo estimado de entrega')
                            ->default(true)
                            ->live(),
                        TextInput::make('delivery_time_text')
                            ->label('Texto de tiempo de entrega')
                            ->placeholder('Ej: 15-25 min, 30-45 min')
                            ->maxLength(50)
                            ->visible(fn (Get $get): bool => (bool) $get('show_delivery_time')),
                    ]),

                Section::make('Paleta de Colores de la Marca')
                    ->description('Personaliza los acentos principales para alinearlos con la identidad de tu negocio.')
                    ->columnSpan(['default' => 1, 'md' => 6])
                    ->columns(['default' => 1, 'sm' => 2])
                    ->schema([
                        ColorPicker::make('primary_color')
                            ->label('Color Primario')
                            ->helperText('Color principal para botones, destaques y acentos.')
                            ->required(),
                        ColorPicker::make('secondary_color')
                            ->label('Color Secundario')
                            ->helperText('Color de contraste para badges de descuento y ofertas.')
                            ->required(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        if (! $this->activeCompany) {
            return;
        }

        $state = $this->form->getState();
        $manager = app(CompanySettingsManager::class);

        $allowedKeys = [
            'primary_color',
            'secondary_color',
            'show_search',
            'show_delivery_time',
            'delivery_time_text',
            'show_free_shipping_bar',
            'free_shipping_threshold',
            'show_promo_banner',
            'promo_title',
            'promo_subtitle',
            'promo_code',
            'show_featured_carousel',
        ];

        $settings = [];
        foreach ($allowedKeys as $key) {
            if (array_key_exists($key, $state)) {
                $settings['catalog.'.$key] = $state[$key];
            }
        }

        $manager->setMany($this->activeCompany, $settings, 'catalog');
        PublicCatalogCache::bumpCompany((int) $this->activeCompany->id);

        Notification::make()
            ->title('Diseño actualizado con éxito')
            ->body('Los cambios ya están visibles en el catálogo público.')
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
                ->label('Guardar cambios')
                ->icon('heroicon-o-check')
                ->action('save'),
        ]);
    }
}
