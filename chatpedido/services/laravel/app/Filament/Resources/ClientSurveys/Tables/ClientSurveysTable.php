<?php

namespace App\Filament\Resources\ClientSurveys\Tables;

use App\Domain\Surveys\Models\ClientSurvey;
use App\Domain\Surveys\Services\SurveyQuoteCalculator;
use App\Domain\Surveys\Services\SurveySchemaBuilder;
use App\Filament\Resources\ClientQuotes\ClientQuoteResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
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
                Action::make('share_link')
                    ->iconButton()
                    ->tooltip('Compartir enlace al cliente')
                    ->icon(Heroicon::OutlinedLink)
                    ->color('primary')
                    ->modalHeading(fn (ClientSurvey $record): string => 'Compartir encuesta — ' . $record->title)
                    ->modalWidth('lg')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Cerrar')
                    ->modalContent(fn (ClientSurvey $record) => view('surveys.share-link-modal', [
                        'survey' => $record,
                        'publicUrl' => $record->getPublicUrl(),
                        'whatsappUrl' => $record->getWhatsappShareUrl(),
                    ])),
                Action::make('generate_quote')
                    ->iconButton()
                    ->tooltip('Generar Cotización / Informe Técnico')
                    ->icon(Heroicon::OutlinedCalculator)
                    ->color('warning')
                    ->modalHeading(fn (ClientSurvey $record): string => 'Generar Cotización — ' . $record->title)
                    ->modalDescription('Se calculará el desglose técnico por fases e ítems a partir de las respuestas de esta encuesta.')
                    ->modalSubmitActionLabel('Generar Cotización')
                    ->schema([
                        TextInput::make('hourly_rate')
                            ->label('Tarifa por hora (USD)')
                            ->numeric()
                            ->prefix('$')
                            ->step(0.5)
                            ->minValue(0)
                            ->default(20.00)
                            ->required(),
                    ])
                    ->action(function (ClientSurvey $record, array $data) {
                        $quote = SurveyQuoteCalculator::createQuoteFromSurvey(
                            $record,
                            (float) ($data['hourly_rate'] ?? 20.0)
                        );

                        Notification::make()
                            ->title('Cotización generada: ' . $quote->quote_number)
                            ->success()
                            ->send();

                        return redirect()->to(ClientQuoteResource::getUrl('edit', ['record' => $quote]));
                    }),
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
