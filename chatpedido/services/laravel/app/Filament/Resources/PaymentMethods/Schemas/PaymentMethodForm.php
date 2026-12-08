<?php

namespace App\Filament\Resources\PaymentMethods\Schemas;

use App\Domain\Catalog\Models\PaymentMethod;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PaymentMethodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Método de Pago')
                    ->columns(2)
                    ->schema([
                        Select::make('type')
                            ->label('Tipo de método')
                            ->options(PaymentMethod::TYPES)
                            ->live()
                            ->required(),
                        TextInput::make('label')
                            ->label('Nombre visible')
                            ->placeholder('Ej: Pago Móvil Banesco')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('currency')
                            ->label('Moneda (opcional)')
                            ->placeholder('VES, USD, USDT')
                            ->nullable()
                            ->maxLength(12),
                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->numeric()
                            ->minValue(0)
                            ->default(0),
                        Toggle::make('is_active')
                            ->label('Activo en el catálogo')
                            ->default(true)
                            ->columnSpanFull(),
                        Textarea::make('instructions')
                            ->label('Instrucciones para el cliente (opcional)')
                            ->helperText('Ej: Enviar capture por WhatsApp o indicar si necesita vuelto')
                            ->nullable()
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),

                Section::make('Datos para el cliente')
                    ->columns(2)
                    ->visible(fn (Get $get): bool => filled($get('type')) && ! in_array($get('type'), ['cash', 'pos'], true))
                    ->schema([
                        TextInput::make('details.bank')
                            ->label('Banco')
                            ->maxLength(120)
                            ->visible(fn (Get $get): bool => in_array($get('type'), ['pago_movil', 'bank_transfer'], true)),

                        TextInput::make('details.phone')
                            ->label('Teléfono')
                            ->maxLength(40)
                            ->visible(fn (Get $get): bool => $get('type') === 'pago_movil'),

                        TextInput::make('details.account_type')
                            ->label('Tipo de cuenta')
                            ->placeholder('Corriente / Ahorro')
                            ->maxLength(40)
                            ->visible(fn (Get $get): bool => $get('type') === 'bank_transfer'),

                        TextInput::make('details.account_number')
                            ->label('Nro. de cuenta')
                            ->maxLength(60)
                            ->visible(fn (Get $get): bool => $get('type') === 'bank_transfer'),

                        TextInput::make('details.document_id')
                            ->label('Cédula / RIF')
                            ->maxLength(40)
                            ->visible(fn (Get $get): bool => in_array($get('type'), ['pago_movil', 'bank_transfer'], true)),

                        TextInput::make('details.email_or_phone')
                            ->label('Correo / Teléfono')
                            ->maxLength(120)
                            ->visible(fn (Get $get): bool => $get('type') === 'zelle'),

                        TextInput::make('details.pay_id')
                            ->label('Binance / Pay ID')
                            ->maxLength(80)
                            ->visible(fn (Get $get): bool => $get('type') === 'binance'),

                        TextInput::make('details.email')
                            ->label('Correo')
                            ->maxLength(120)
                            ->visible(fn (Get $get): bool => $get('type') === 'binance'),

                        TextInput::make('details.alias')
                            ->label('Alias')
                            ->maxLength(80)
                            ->visible(fn (Get $get): bool => $get('type') === 'binance'),

                        TextInput::make('details.email_or_link')
                            ->label('Correo / Usuario')
                            ->maxLength(160)
                            ->visible(fn (Get $get): bool => $get('type') === 'paypal'),

                        TextInput::make('details.holder')
                            ->label('Titular')
                            ->maxLength(120)
                            ->visible(fn (Get $get): bool => in_array($get('type'), ['pago_movil', 'bank_transfer', 'zelle', 'paypal'], true)),

                        Repeater::make('details.custom_fields')
                            ->label('Campos personalizados')
                            ->addActionLabel('Agregar campo')
                            ->columns(2)
                            ->columnSpanFull()
                            ->visible(fn (Get $get): bool => $get('type') === 'other')
                            ->schema([
                                TextInput::make('label')
                                    ->label('Etiqueta')
                                    ->required()
                                    ->maxLength(80),
                                TextInput::make('value')
                                    ->label('Valor')
                                    ->required()
                                    ->maxLength(255),
                            ]),
                    ]),
            ]);
    }
}
