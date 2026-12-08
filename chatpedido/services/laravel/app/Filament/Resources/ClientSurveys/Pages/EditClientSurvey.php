<?php

namespace App\Filament\Resources\ClientSurveys\Pages;

use App\Domain\Surveys\Models\ClientSurvey;
use App\Domain\Surveys\Services\SurveySchemaBuilder;
use App\Filament\Resources\ClientSurveys\ClientSurveyResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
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
