<?php

namespace App\Filament\Resources\ClientSurveys\Pages;

use App\Domain\Surveys\Models\ClientSurvey;
use App\Domain\Surveys\Services\SurveyQuoteCalculator;
use App\Domain\Surveys\Services\SurveySchemaBuilder;
use App\Filament\Resources\ClientQuotes\ClientQuoteResource;
use App\Filament\Resources\ClientSurveys\ClientSurveyResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditClientSurvey extends EditRecord
{
    protected static string $resource = ClientSurveyResource::class;

    public function updated(string $property): void
    {
        if (! str_starts_with($property, 'data.') || ! $this->record instanceof ClientSurvey) {
            return;
        }

        try {
            $raw = $this->form->getRawState();
            $payload = [];

            if (filled($raw['prospect_client_id'] ?? null)) {
                $payload['prospect_client_id'] = (int) $raw['prospect_client_id'];
            }

            if (filled($raw['template_id'] ?? null)) {
                $payload['template_id'] = (int) $raw['template_id'];
            }

            if (filled($raw['title'] ?? null)) {
                $payload['title'] = (string) $raw['title'];
            }

            if (filled($raw['status'] ?? null)) {
                $payload['status'] = (string) $raw['status'];
            }

            if (array_key_exists('public_enabled', $raw)) {
                $payload['public_enabled'] = (bool) $raw['public_enabled'];
            }

            if (array_key_exists('internal_notes', $raw)) {
                $payload['internal_notes'] = $raw['internal_notes'];
            }

            if (array_key_exists('answers', $raw) && is_array($raw['answers'])) {
                $payload['answers'] = $raw['answers'];
            }

            if ($payload !== []) {
                $this->record->fill($payload);
                $this->record->save();
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('share_link')
                ->label('Enlace Cliente')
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
                ->label('Generar Cotización')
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
                ->label('JSON Presupuesto')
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
                ->label('Ver / Imprimir Resumen')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('info')
                ->url(fn (ClientSurvey $record): string => route('admin.client-surveys.summary', $record))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
