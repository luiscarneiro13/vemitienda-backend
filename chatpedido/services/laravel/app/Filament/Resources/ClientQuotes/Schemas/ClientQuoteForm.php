<?php

namespace App\Filament\Resources\ClientQuotes\Schemas;

use App\Domain\Surveys\Models\ClientQuote;
use App\Domain\Surveys\Models\ClientSurvey;
use App\Domain\Surveys\Services\SurveyQuoteCalculator;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ClientQuoteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos Generales de la Cotización')
                    ->description('Encuesta origen, cliente prospecto, estado comercial y vigencia.')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        TextInput::make('quote_number')
                            ->label('Número de Cotización')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('Se genera automáticamente (COT-YYYY-NNN)')
                            ->visibleOn('edit'),

                        DatePicker::make('valid_until')
                            ->label('Válida hasta')
                            ->default(fn () => now()->addDays(15))
                            ->displayFormat('d/m/Y')
                            ->native(false),

                        Select::make('client_survey_id')
                            ->label('Encuesta Base')
                            ->relationship('survey', 'title')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (int|string|null $state, Get $get, Set $set): void {
                                if (blank($state)) {
                                    return;
                                }

                                $survey = ClientSurvey::with('prospectClient')->find($state);
                                if (! $survey) {
                                    return;
                                }

                                $set('prospect_client_id', $survey->prospect_client_id);

                                if (blank($get('phases'))) {
                                    $rate = (float) ($get('hourly_rate') ?: 10.0);
                                    $calc = SurveyQuoteCalculator::calculate($survey, $rate);
                                    $set('title', $calc['title']);
                                    $set('commercial_model', $calc['commercial_model']);
                                    $set('monthly_support_fee', $calc['monthly_support_fee']);
                                    $set('phases', $calc['phases']);
                                    $set('external_costs', $calc['external_costs']);
                                    $set('warnings', $calc['warnings']);
                                    $set('payment_terms', $calc['payment_terms']);
                                }
                            }),

                        Select::make('prospect_client_id')
                            ->label('Cliente Prospecto')
                            ->relationship('prospectClient', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('title')
                            ->label('Título de la Propuesta')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        ToggleButtons::make('status')
                            ->label('Estado')
                            ->options(ClientQuote::STATUS_LABELS)
                            ->default(ClientQuote::STATUS_DRAFT)
                            ->inline()
                            ->required()
                            ->columnSpanFull(),

                        ToggleButtons::make('commercial_model')
                            ->label('Modelo Comercial')
                            ->options(ClientQuote::COMMERCIAL_MODEL_LABELS)
                            ->default('medida')
                            ->inline()
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Parámetros Financieros y Resumen en Vivo')
                    ->description('Ajusta la tarifa por hora, descuento o mensualidad para recalcular automáticamente.')
                    ->icon(Heroicon::OutlinedCurrencyDollar)
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 3])
                            ->schema([
                                TextInput::make('hourly_rate')
                                    ->label('Tarifa por hora (USD)')
                                    ->numeric()
                                    ->prefix('$')
                                    ->step(0.5)
                                    ->minValue(0)
                                    ->default(10.00)
                                    ->required()
                                    ->live(debounce: 400),

                                TextInput::make('discount_pct')
                                    ->label('Descuento (%)')
                                    ->numeric()
                                    ->suffix('%')
                                    ->step(0.5)
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->default(0.00)
                                    ->live(debounce: 400),

                                TextInput::make('monthly_support_fee')
                                    ->label('Hosting + Soporte Mensual (USD)')
                                    ->numeric()
                                    ->prefix('$')
                                    ->step(1)
                                    ->minValue(0)
                                    ->default(50.00)
                                    ->live(debounce: 400),
                            ]),

                        Grid::make(['default' => 2, 'md' => 4])
                            ->schema([
                                TextEntry::make('live_total_hours')
                                    ->label('Horas Incluidas')
                                    ->badge()
                                    ->color('info')
                                    ->state(function (Get $get): string {
                                        $totals = self::liveTotals($get);

                                        return number_format($totals['total_hours'], 1) . ' h';
                                    }),

                                TextEntry::make('live_total_weeks')
                                    ->label('Duración Estimada')
                                    ->badge()
                                    ->color('gray')
                                    ->state(function (Get $get): string {
                                        $totals = self::liveTotals($get);

                                        return number_format($totals['total_weeks'], 1) . ' semanas';
                                    }),

                                TextEntry::make('live_subtotal')
                                    ->label('Subtotal / Descuento')
                                    ->state(function (Get $get): string {
                                        $totals = self::liveTotals($get);
                                        $text = '$' . number_format($totals['subtotal'], 2);

                                        if ($totals['discount_amount'] > 0) {
                                            $text .= ' (-$' . number_format($totals['discount_amount'], 2) . ')';
                                        }

                                        return $text;
                                    }),

                                TextEntry::make('live_total')
                                    ->label('Total Inversión')
                                    ->badge()
                                    ->color('success')
                                    ->weight('bold')
                                    ->state(function (Get $get): string {
                                        $totals = self::liveTotals($get);

                                        return '$' . number_format($totals['total'], 2) . ' USD';
                                    }),
                            ]),
                    ]),

                Section::make('Alertas y Observaciones Automáticas')
                    ->description('Inconsistencias detectadas en la encuesta que conviene validar antes de enviar. Son internas y no salen en el PDF.')
                    ->icon(Heroicon::OutlinedExclamationTriangle)
                    ->columnSpanFull()
                    ->collapsible()
                    ->collapsed(fn (Get $get): bool => ! is_array($get('warnings')) || count($get('warnings')) === 0)
                    ->schema([
                        Repeater::make('warnings')
                            ->label('Alertas internas (no salen en el PDF)')
                            ->simple(
                                TextInput::make('warning')
                                    ->label('Alerta')
                                    ->required()
                            )
                            ->addActionLabel('Agregar observación')
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),

                Section::make('Desglose Técnico por Fases e Ítems')
                    ->description('Activa o desactiva fases/módulos y ajusta horas o descripciones técnicas para el Informe PDF.')
                    ->icon(Heroicon::OutlinedQueueList)
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('phases')
                            ->label('Fases del Proyecto')
                            ->addActionLabel('Agregar fase')
                            ->collapsible()
                            ->itemLabel(function (array $state, Get $get): ?string {
                                $name = (string) ($state['name'] ?? 'Nueva fase');
                                $included = array_key_exists('included', $state)
                                    ? filter_var($state['included'], FILTER_VALIDATE_BOOLEAN)
                                    : true;

                                $hours = 0.0;
                                foreach (is_array($state['items'] ?? null) ? $state['items'] : [] as $item) {
                                    if (! is_array($item)) {
                                        continue;
                                    }

                                    $itemIncluded = array_key_exists('included', $item)
                                        ? filter_var($item['included'], FILTER_VALIDATE_BOOLEAN)
                                        : true;

                                    if ($itemIncluded) {
                                        $hours += max(0.0, (float) ($item['hours'] ?? 0));
                                    }
                                }

                                $rate = max(0.0, (float) ($get('hourly_rate') ?: 10.0));
                                $amount = number_format(round($hours * $rate, 2), 2);
                                $hoursFmt = number_format($hours, 1);
                                $prefix = $included ? '' : '[EXCLUIDA] ';

                                return "{$prefix}{$name} — {$hoursFmt} h (\${$amount})";
                            })
                            ->schema([
                                Grid::make(['default' => 1, 'md' => 12])
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nombre de la Fase')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->columnSpan(['default' => 1, 'md' => 7]),

                                        TextInput::make('weeks')
                                            ->label('Semanas')
                                            ->numeric()
                                            ->step(0.5)
                                            ->minValue(0)
                                            ->suffix('sem')
                                            ->default(1.0)
                                            ->live(debounce: 400)
                                            ->columnSpan(['default' => 1, 'md' => 3]),

                                        Toggle::make('included')
                                            ->label('Incluir')
                                            ->default(true)
                                            ->inline(false)
                                            ->live()
                                            ->columnSpan(['default' => 1, 'md' => 2]),
                                    ]),

                                Textarea::make('description')
                                    ->label('Descripción de la fase')
                                    ->rows(2)
                                    ->autosize()
                                    ->columnSpanFull(),

                                Repeater::make('items')
                                    ->label('Módulos / Entregables de la Fase')
                                    ->addActionLabel('Agregar módulo')
                                    ->collapsible()
                                    ->itemLabel(function (array $state): ?string {
                                        $module = (string) ($state['module'] ?? 'Nuevo módulo');
                                        $hours = number_format((float) ($state['hours'] ?? 0), 1);
                                        $included = array_key_exists('included', $state)
                                            ? filter_var($state['included'], FILTER_VALIDATE_BOOLEAN)
                                            : true;

                                        return ($included ? '' : '[NO] ') . "{$module} ({$hours} h)";
                                    })
                                    ->schema([
                                        Grid::make(['default' => 1, 'md' => 12])
                                            ->schema([
                                                TextInput::make('module')
                                                    ->label('Módulo / Entregable')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->live(onBlur: true)
                                                    ->columnSpan(['default' => 1, 'md' => 7]),

                                                TextInput::make('hours')
                                                    ->label('Horas')
                                                    ->numeric()
                                                    ->step(0.5)
                                                    ->minValue(0)
                                                    ->suffix('h')
                                                    ->required()
                                                    ->live(debounce: 400)
                                                    ->columnSpan(['default' => 1, 'md' => 3]),

                                                Toggle::make('included')
                                                    ->label('Incluir')
                                                    ->default(true)
                                                    ->inline(false)
                                                    ->live()
                                                    ->columnSpan(['default' => 1, 'md' => 2]),
                                            ]),

                                        Textarea::make('description')
                                            ->label('Descripción técnica (visible en el Informe PDF)')
                                            ->rows(2)
                                            ->autosize()
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                            ])
                            ->columnSpanFull(),
                    ]),

                Section::make('Costos Externos y Exclusiones')
                    ->description('Rubros externos (hosting, hardware, tiendas Apple/Google, WhatsApp API, equipo fiscal) y exclusiones de alcance.')
                    ->icon(Heroicon::OutlinedShieldExclamation)
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('external_costs')
                            ->label('Exclusiones y Costos de Terceros')
                            ->addActionLabel('Agregar exclusión / costo externo')
                            ->defaultItems(0)
                            ->schema([
                                Grid::make(['default' => 1, 'md' => 2])
                                    ->schema([
                                        TextInput::make('concept')
                                            ->label('Concepto')
                                            ->required()
                                            ->maxLength(255),

                                        TextInput::make('cost')
                                            ->label('Costo / Condición')
                                            ->required()
                                            ->maxLength(255),
                                    ]),

                                Textarea::make('notes')
                                    ->label('Detalle')
                                    ->rows(2)
                                    ->autosize()
                                    ->columnSpanFull(),
                            ])
                            ->columnSpanFull(),
                    ]),

                Section::make('Condiciones Comerciales y Notas')
                    ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Textarea::make('payment_terms')
                            ->label('Condiciones de pago y entrega')
                            ->rows(3)
                            ->autosize()
                            ->columnSpanFull(),

                        Textarea::make('notes')
                            ->label('Notas adicionales / acuerdos de reunión')
                            ->rows(3)
                            ->autosize()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    /**
     * @return array{total_hours: float, total_weeks: float, subtotal: float, discount_amount: float, total: float}
     */
    private static function liveTotals(Get $get): array
    {
        $phases = $get('phases');

        return ClientQuote::calculateTotalsFromState(
            is_array($phases) ? $phases : [],
            (float) ($get('hourly_rate') ?: 0.0),
            (float) ($get('discount_pct') ?: 0.0)
        );
    }
}
