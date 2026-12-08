<?php

namespace App\Http\Controllers;

use App\Domain\Surveys\Models\ClientSurvey;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicClientSurveyController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const GROUP_LABELS = [
        'negocio' => 'Negocio y dolores',
        'miembros' => 'Miembros y acceso',
        'cobros' => 'Cobros y caja',
        'servicios' => 'Servicios',
        'plataformas' => 'Plataformas y presupuesto',
    ];

    public function show(string $token): View
    {
        $survey = ClientSurvey::with(['template', 'prospectClient'])
            ->where('public_token', $token)
            ->firstOrFail();

        if (! $survey->public_enabled) {
            return view('surveys.public', [
                'survey' => $survey,
                'disabled' => true,
                'groups' => [],
                'answers' => [],
                'autosaveUrl' => '',
                'submitUrl' => '',
            ]);
        }

        $sectionsData = is_array($survey->template?->schema)
            ? ($survey->template->schema['sections'] ?? [])
            : [];

        $grouped = [];

        if (is_array($sectionsData)) {
            foreach ($sectionsData as $index => $sectionData) {
                if (! is_array($sectionData)) {
                    continue;
                }

                $groupKey = isset($sectionData['group']) && trim((string) $sectionData['group']) !== ''
                    ? trim((string) $sectionData['group'])
                    : 'general';

                if (! isset($grouped[$groupKey])) {
                    $grouped[$groupKey] = [
                        'key' => $groupKey,
                        'label' => self::GROUP_LABELS[$groupKey] ?? ucfirst($groupKey),
                        'sections' => [],
                    ];
                }

                $grouped[$groupKey]['sections'][] = $sectionData;
            }
        }

        return view('surveys.public', [
            'survey' => $survey,
            'disabled' => false,
            'groups' => array_values($grouped),
            'answers' => is_array($survey->answers) ? $survey->answers : [],
            'autosaveUrl' => route('public.client-surveys.autosave', ['token' => $token]),
            'submitUrl' => route('public.client-surveys.submit', ['token' => $token]),
        ]);
    }

    public function autosave(Request $request, string $token): JsonResponse
    {
        $survey = ClientSurvey::with('template')
            ->where('public_token', $token)
            ->firstOrFail();

        if (! $survey->public_enabled) {
            abort(403, 'Encuesta cerrada');
        }

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
        ]);

        $filteredAnswers = $this->filterAllowedAnswers($survey, $validated['answers'] ?? []);

        $existingAnswers = is_array($survey->answers) ? $survey->answers : [];
        $survey->answers = array_merge($existingAnswers, $filteredAnswers);

        if ($survey->status === ClientSurvey::STATUS_DRAFT) {
            $survey->status = ClientSurvey::STATUS_IN_PROGRESS;
        }

        $survey->save();

        return response()->json([
            'ok' => true,
            'saved_at' => now()->format('H:i:s'),
            'complexity_level' => $survey->complexity_level,
        ]);
    }

    public function submit(Request $request, string $token): JsonResponse
    {
        $survey = ClientSurvey::with('template')
            ->where('public_token', $token)
            ->firstOrFail();

        if (! $survey->public_enabled) {
            abort(403, 'Encuesta cerrada');
        }

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
        ]);

        $filteredAnswers = $this->filterAllowedAnswers($survey, $validated['answers'] ?? []);

        $existingAnswers = is_array($survey->answers) ? $survey->answers : [];
        $survey->answers = array_merge($existingAnswers, $filteredAnswers);
        $survey->status = ClientSurvey::STATUS_COMPLETED;
        $survey->completed_at = now();
        $survey->submitted_at = now();
        $survey->save();

        return response()->json([
            'ok' => true,
            'submitted_at' => $survey->submitted_at->format('d/m/Y H:i'),
        ]);
    }

    /**
     * @param  array<string, mixed>  $incomingAnswers
     * @return array<string, mixed>
     */
    private function filterAllowedAnswers(ClientSurvey $survey, array $incomingAnswers): array
    {
        $allowedKeys = $this->extractAllowedFieldKeys($survey);

        if ($allowedKeys === []) {
            return [];
        }

        return array_intersect_key($incomingAnswers, array_flip($allowedKeys));
    }

    /**
     * @return array<int, string>
     */
    private function extractAllowedFieldKeys(ClientSurvey $survey): array
    {
        $sections = is_array($survey->template?->schema)
            ? ($survey->template->schema['sections'] ?? [])
            : [];

        if (! is_array($sections)) {
            return [];
        }

        $keys = [];

        foreach ($sections as $section) {
            if (! is_array($section)) {
                continue;
            }

            $fields = $section['fields'] ?? $section['questions'] ?? [];

            if (! is_array($fields)) {
                continue;
            }

            foreach ($fields as $field) {
                if (is_array($field) && ! empty($field['key'])) {
                    $keys[] = (string) $field['key'];
                }
            }
        }

        return array_values(array_unique($keys));
    }
}
