<?php

namespace App\Filament\Resources\ClientSurveys\Pages;

use App\Domain\Surveys\Models\ClientSurvey;
use App\Domain\Surveys\Models\ClientSurveyTemplate;
use App\Domain\Surveys\Models\ProspectClient;
use App\Filament\Resources\ClientSurveys\ClientSurveyResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateClientSurvey extends CreateRecord
{
    protected static string $resource = ClientSurveyResource::class;

    public ?int $draftSurveyId = null;

    public function updated(string $property): void
    {
        if (! str_starts_with($property, 'data.')) {
            return;
        }

        try {
            $raw = $this->form->getRawState();

            if (empty($raw['prospect_client_id'])) {
                return;
            }

            $templateId = ! empty($raw['template_id'])
                ? (int) $raw['template_id']
                : ClientSurveyTemplate::where('slug', 'gimnasio-general')->value('id');

            if (! $templateId) {
                return;
            }

            $title = trim((string) ($raw['title'] ?? ''));

            if ($title === '') {
                $clientName = ProspectClient::find($raw['prospect_client_id'])?->name ?? 'Cliente';
                $title = 'Levantamiento — ' . $clientName;
                $this->data['title'] = $title;
            }

            $payload = [
                'prospect_client_id' => (int) $raw['prospect_client_id'],
                'template_id' => (int) $templateId,
                'title' => $title,
                'status' => filled($raw['status'] ?? null)
                    ? (string) $raw['status']
                    : ClientSurvey::STATUS_IN_PROGRESS,
                'internal_notes' => $raw['internal_notes'] ?? null,
                'answers' => is_array($raw['answers'] ?? null) ? $raw['answers'] : [],
                'created_by' => auth()->id(),
            ];

            if ($this->draftSurveyId !== null) {
                $existing = ClientSurvey::find($this->draftSurveyId);

                if ($existing) {
                    $existing->fill($payload)->save();

                    return;
                }
            }

            $survey = ClientSurvey::create($payload);
            $this->draftSurveyId = $survey->getKey();
        } catch (\Throwable $e) {
            report($e);
        }
    }

    protected function handleRecordCreation(array $data): Model
    {
        if ($this->draftSurveyId !== null) {
            $existing = ClientSurvey::find($this->draftSurveyId);

            if ($existing) {
                $existing->fill($data);
                $existing->save();

                return $existing;
            }
        }

        return parent::handleRecordCreation($data);
    }
}
