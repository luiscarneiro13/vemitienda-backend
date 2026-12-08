<?php

namespace App\Filament\Resources\ClientSurveys\Tables;

use App\Domain\Surveys\Models\ClientSurvey;
use App\Domain\Surveys\Services\SurveySchemaBuilder;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ClientSurveysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('prospectClient.name')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('prospectClient.phone')
                    ->label('WhatsApp/Tel')
                    ->searchable()
                    ->placeholder('—'),
                TextColumn::make('template.name')
                    ->label('Plantilla')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('complexity_level')
                    ->label('Complejidad')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Básico' => 'success',
                        'Intermedio' => 'info',
                        'Avanzado' => 'warning',
                        'Enterprise' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => ClientSurvey::STATUS_LABELS[$state] ?? (string) $state)
                    ->color(fn (?string $state): string => match ($state) {
                        ClientSurvey::STATUS_DRAFT => 'gray',
                        ClientSurvey::STATUS_IN_PROGRESS => 'warning',
                        ClientSurvey::STATUS_COMPLETED => 'success',
                        ClientSurvey::STATUS_QUOTED => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(ClientSurvey::STATUS_LABELS),
                SelectFilter::make('complexity_level')
                    ->label('Complejidad')
                    ->options([
                        'Básico' => 'Básico',
                        'Intermedio' => 'Intermedio',
                        'Avanzado' => 'Avanzado',
                        'Enterprise' => 'Enterprise',
                    ]),
            ])
            ->recordActions([
                Action::make('quote_json')
                    ->iconButton()
                    ->tooltip('Resultado JSON para presupuesto')
                    ->icon(Heroicon::OutlinedCodeBracketSquare)
                    ->color('success')
                    ->modalHeading(fn (ClientSurvey $record): string => 'Resultado JSON — ' . $record->title)
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Cerrar')
                    ->modalContent(fn (ClientSurvey $record) => view('surveys.quote-json-modal', [
                        'json' => SurveySchemaBuilder::buildQuoteJson($record),
                    ])),
                Action::make('summary')
                    ->iconButton()
                    ->tooltip('Ver / Imprimir Resumen')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->color('info')
                    ->url(fn (ClientSurvey $record): string => route('admin.client-surveys.summary', $record))
                    ->openUrlInNewTab(),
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
