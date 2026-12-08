<?php

namespace App\Filament\Resources\ClientQuotes\Tables;

use App\Domain\Surveys\Models\ClientQuote;
use App\Filament\Resources\ClientQuotes\ClientQuoteResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ClientQuotesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('quote_number')
                    ->label('N° Cotización')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->copyable(),
                TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->limit(42)
                    ->tooltip(fn (ClientQuote $record): string => $record->title),
                TextColumn::make('prospectClient.name')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('total_hours')
                    ->label('Horas')
                    ->numeric(decimalPlaces: 1)
                    ->suffix(' h')
                    ->sortable(),
                TextColumn::make('total_weeks')
                    ->label('Duración')
                    ->numeric(decimalPlaces: 1)
                    ->suffix(' sem')
                    ->toggleable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('USD')
                    ->weight('bold')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ClientQuote::STATUS_LABELS[$state] ?? (string) $state)
                    ->color(fn (?string $state): string => match ($state) {
                        ClientQuote::STATUS_DRAFT => 'gray',
                        ClientQuote::STATUS_SENT => 'info',
                        ClientQuote::STATUS_APPROVED => 'success',
                        ClientQuote::STATUS_REJECTED => 'danger',
                        ClientQuote::STATUS_EXPIRED => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('valid_until')
                    ->label('Válida hasta')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(ClientQuote::STATUS_LABELS),
                SelectFilter::make('commercial_model')
                    ->label('Modelo Comercial')
                    ->options(ClientQuote::COMMERCIAL_MODEL_LABELS),
            ])
            ->recordActions([
                Action::make('proposal')
                    ->iconButton()
                    ->tooltip('Ver / Imprimir Informe Técnico PDF')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->color('info')
                    ->url(fn (ClientQuote $record): string => route('admin.client-quotes.proposal', $record))
                    ->openUrlInNewTab(),
                Action::make('duplicate')
                    ->iconButton()
                    ->tooltip('Duplicar cotización')
                    ->icon(Heroicon::OutlinedDocumentDuplicate)
                    ->color('gray')
                    ->action(function (ClientQuote $record) {
                        $copy = $record->replicate(['quote_number']);
                        $copy->quote_number = null;
                        $copy->status = ClientQuote::STATUS_DRAFT;
                        $copy->title = $record->title . ' (Copia)';
                        $copy->valid_until = now()->addDays(15);
                        $copy->save();

                        Notification::make()
                            ->title('Cotización duplicada: ' . $copy->quote_number)
                            ->success()
                            ->send();

                        return redirect()->to(ClientQuoteResource::getUrl('edit', ['record' => $copy]));
                    }),
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Editar'),
                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Eliminar'),
            ])
            ->toolbarActions([]);
    }
}
