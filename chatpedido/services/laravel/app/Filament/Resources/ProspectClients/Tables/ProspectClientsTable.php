<?php

namespace App\Filament\Resources\ProspectClients\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProspectClientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Negocio / Cliente')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('contact_name')
                    ->label('Contacto')
                    ->searchable()
                    ->placeholder('—'),
                TextColumn::make('phone')
                    ->label('WhatsApp/Tel')
                    ->searchable()
                    ->placeholder('—'),
                TextColumn::make('email')
                    ->label('Correo')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('city')
                    ->label('Ciudad')
                    ->searchable()
                    ->placeholder('—'),
                TextColumn::make('industry')
                    ->label('Industria')
                    ->badge()
                    ->color('gray')
                    ->placeholder('—'),
                TextColumn::make('surveys_count')
                    ->label('Encuestas')
                    ->counts('surveys')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('created_at')
                    ->label('Registrado')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }
}
