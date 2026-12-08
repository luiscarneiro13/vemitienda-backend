<?php

namespace App\Filament\Resources\PaymentMethods\Tables;

use App\Domain\Catalog\Models\PaymentMethod;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PaymentMethodsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->label('Nombre')
                    ->searchable(),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => PaymentMethod::TYPES[$state] ?? (string) $state),
                TextColumn::make('currency')
                    ->label('Moneda')
                    ->placeholder('—'),
                ToggleColumn::make('is_active')
                    ->label('Activo'),
                TextColumn::make('sort_order')
                    ->label('Orden')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([])
            ->reorderable('sort_order')
            ->defaultSort('sort_order');
    }
}
