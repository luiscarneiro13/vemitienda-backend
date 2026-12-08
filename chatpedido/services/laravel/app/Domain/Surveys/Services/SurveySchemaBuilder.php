<?php

namespace App\Domain\Surveys\Services;

use App\Domain\Surveys\Models\ClientSurvey;
use App\Domain\Surveys\Models\ClientSurveyTemplate;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Support\Icons\Heroicon;

class SurveySchemaBuilder
{
    /**
     * @return array<int, Section>
     */
    public static function buildFormSections(?ClientSurveyTemplate $template): array
    {
        if (! $template || ! is_array($template->schema)) {
            return [];
        }

        $sectionsData = $template->schema['sections'] ?? [];

        if (! is_array($sectionsData)) {
            return [];
        }

        $sections = [];

        foreach ($sectionsData as $sectionData) {
            if (! is_array($sectionData)) {
                continue;
            }

            $fields = [];
            $questions = $sectionData['fields'] ?? $sectionData['questions'] ?? [];

            if (! is_array($questions)) {
                continue;
            }

            foreach ($questions as $question) {
                if (! is_array($question) || empty($question['key'])) {
                    continue;
                }

                $component = self::buildFieldComponent($question);

                if ($component !== null) {
                    $fields[] = $component;
                }
            }

            if ($fields === []) {
                continue;
            }

            $section = Section::make((string) ($sectionData['title'] ?? 'Sección'))
                ->collapsible()
                ->collapsed(false)
                ->columns(2)
                ->schema($fields);

            if (! empty($sectionData['description'])) {
                $section->description((string) $sectionData['description']);
            }

            $sections[] = $section;
        }

        return $sections;
    }

    /**
     * @param  array<int, mixed>  $appendToLastStep
     * @return array<int, Step>
     */
    public static function buildWizardSteps(?ClientSurveyTemplate $template, array $appendToLastStep = []): array
    {
        if (! $template || ! is_array($template->schema)) {
            return [];
        }

        $sectionsData = $template->schema['sections'] ?? [];

        if (! is_array($sectionsData)) {
            return [];
        }

        $builtSections = [];

        foreach (array_values($sectionsData) as $index => $sectionData) {
            if (! is_array($sectionData)) {
                continue;
            }

            $fields = [];
            $questions = $sectionData['fields'] ?? $sectionData['questions'] ?? [];

            if (! is_array($questions)) {
                continue;
            }

            foreach ($questions as $question) {
                if (! is_array($question) || empty($question['key'])) {
                    continue;
                }

                $component = self::buildFieldComponent($question);

                if ($component !== null) {
                    $fields[] = $component;
                }
            }

            if ($fields === []) {
                continue;
            }

            $rawTitle = (string) ($sectionData['title'] ?? 'Sección ' . ($index + 1));
            $cleanTitle = trim((string) preg_replace('/^\d+\.\s*/', '', $rawTitle));

            if ($cleanTitle === '') {
                $cleanTitle = $rawTitle;
            }

            $section = Section::make($cleanTitle)
                ->columns(['default' => 1, 'md' => 2])
                ->schema($fields);

            if (! empty($sectionData['description'])) {
                $section->description((string) $sectionData['description']);
            }

            $groupKey = isset($sectionData['group']) && trim((string) $sectionData['group']) !== ''
                ? trim((string) $sectionData['group'])
                : null;

            $builtSections[] = [
                'group' => $groupKey,
                'raw_title' => $rawTitle,
                'section' => $section,
            ];
        }

        if ($builtSections === []) {
            return [];
        }

        $hasGroups = false;
        foreach ($builtSections as $item) {
            if ($item['group'] !== null) {
                $hasGroups = true;
                break;
            }
        }

        $stepDefinitions = [];

        if ($hasGroups) {
            $groupMeta = [
                'negocio' => [
                    'label' => 'Negocio y dolores',
                    'icon' => Heroicon::OutlinedBuildingStorefront,
                ],
                'miembros' => [
                    'label' => 'Miembros y acceso',
                    'icon' => Heroicon::OutlinedFingerPrint,
                ],
                'cobros' => [
                    'label' => 'Cobros y caja',
                    'icon' => Heroicon::OutlinedBanknotes,
                ],
                'servicios' => [
                    'label' => 'Servicios',
                    'icon' => Heroicon::OutlinedCalendarDays,
                ],
                'plataformas' => [
                    'label' => 'Plataformas y cierre',
                    'icon' => Heroicon::OutlinedDevicePhoneMobile,
                ],
            ];

            $grouped = [];

            foreach ($builtSections as $index => $item) {
                $groupKey = $item['group'] ?? ('_ungrouped_' . $index);

                if (! isset($grouped[$groupKey])) {
                    $meta = $groupMeta[$groupKey] ?? [
                        'label' => self::resolveStepLabel($item['raw_title']),
                        'icon' => self::resolveStepIcon($item['raw_title'], $index),
                    ];

                    $grouped[$groupKey] = [
                        'label' => $meta['label'],
                        'icon' => $meta['icon'],
                        'sections' => [],
                    ];
                }

                $grouped[$groupKey]['sections'][] = $item['section'];
            }

            $stepDefinitions = array_values($grouped);
        } elseif (count($builtSections) <= 4) {
            foreach ($builtSections as $index => $item) {
                $stepDefinitions[] = [
                    'label' => self::resolveStepLabel($item['raw_title']),
                    'icon' => self::resolveStepIcon($item['raw_title'], $index),
                    'sections' => [$item['section']],
                ];
            }
        } else {
            $groups = [
                [
                    'label' => 'Operación',
                    'icon' => Heroicon::OutlinedBuildingStorefront,
                    'sections' => [],
                ],
                [
                    'label' => 'Socios y Acceso',
                    'icon' => Heroicon::OutlinedFingerPrint,
                    'sections' => [],
                ],
                [
                    'label' => 'Cobros y Servicios',
                    'icon' => Heroicon::OutlinedBanknotes,
                    'sections' => [],
                ],
                [
                    'label' => 'Tecnología y Costos',
                    'icon' => Heroicon::OutlinedCpuChip,
                    'sections' => [],
                ],
            ];

            foreach ($builtSections as $index => $item) {
                $groupIndex = match (true) {
                    $index <= 1 => 0,
                    $index <= 3 => 1,
                    $index <= 6 => 2,
                    default => 3,
                };

                $groups[$groupIndex]['sections'][] = $item['section'];
            }

            $stepDefinitions = array_values(array_filter(
                $groups,
                static fn (array $group): bool => $group['sections'] !== []
            ));
        }

        $steps = [];
        $lastIndex = count($stepDefinitions) - 1;

        foreach ($stepDefinitions as $index => $definition) {
            $sections = $definition['sections'];

            if ($index === $lastIndex && $appendToLastStep !== []) {
                $sections = array_merge($sections, $appendToLastStep);
            }

            $steps[] = Step::make($definition['label'])
                ->icon($definition['icon'])
                ->schema($sections);
        }

        return $steps;
    }

    protected static function resolveStepLabel(string $rawTitle): string
    {
        $clean = trim((string) preg_replace('/^\d+\.\s*/', '', $rawTitle));

        if ($clean === '') {
            return 'Sección';
        }

        $normalized = mb_strtolower($clean);

        $shortTitle = match (true) {
            str_contains($normalized, 'gimnasio') && str_contains($normalized, 'operaci') => 'Operación',
            str_contains($normalized, 'situaci') && str_contains($normalized, 'objetivo') => 'Objetivos',
            str_contains($normalized, 'socio') || str_contains($normalized, 'membres') => 'Socios',
            str_contains($normalized, 'acceso') || str_contains($normalized, 'hardware') => 'Acceso',
            str_contains($normalized, 'cobro') || str_contains($normalized, 'factur') => 'Cobros y Caja',
            str_contains($normalized, 'clase') || str_contains($normalized, 'rutina') => 'Clases y Rutinas',
            str_contains($normalized, 'punto de venta') || str_contains($normalized, 'inventario') => 'POS e Inventario',
            str_contains($normalized, 'plataforma') || str_contains($normalized, 'integraci') => 'Plataformas',
            str_contains($normalized, 'presupuesto') || str_contains($normalized, 'plazo') => 'Presupuesto',
            default => $clean,
        };

        return mb_strlen($shortTitle) > 24
            ? rtrim(mb_substr($shortTitle, 0, 21)) . '…'
            : $shortTitle;
    }

    protected static function resolveStepIcon(string $rawTitle, int $index): Heroicon
    {
        $normalized = mb_strtolower($rawTitle);

        return match (true) {
            str_contains($normalized, 'gimnasio') || str_contains($normalized, 'operaci') || str_contains($normalized, 'sede') => Heroicon::OutlinedBuildingStorefront,
            str_contains($normalized, 'objetivo') || str_contains($normalized, 'situaci') || str_contains($normalized, 'meta') => Heroicon::OutlinedFlag,
            str_contains($normalized, 'socio') || str_contains($normalized, 'membres') || str_contains($normalized, 'miembro') => Heroicon::OutlinedIdentification,
            str_contains($normalized, 'acceso') || str_contains($normalized, 'hardware') || str_contains($normalized, 'biometr') => Heroicon::OutlinedFingerPrint,
            str_contains($normalized, 'cobro') || str_contains($normalized, 'caja') || str_contains($normalized, 'factur') => Heroicon::OutlinedBanknotes,
            str_contains($normalized, 'clase') || str_contains($normalized, 'entrenador') || str_contains($normalized, 'rutina') => Heroicon::OutlinedCalendarDays,
            str_contains($normalized, 'venta') || str_contains($normalized, 'pos') || str_contains($normalized, 'inventario') => Heroicon::OutlinedShoppingBag,
            str_contains($normalized, 'plataforma') || str_contains($normalized, 'integraci') || str_contains($normalized, 'migraci') => Heroicon::OutlinedDevicePhoneMobile,
            str_contains($normalized, 'presupuesto') || str_contains($normalized, 'comercial') || str_contains($normalized, 'plazo') => Heroicon::OutlinedCurrencyDollar,
            default => match ($index % 9) {
                0 => Heroicon::OutlinedBuildingStorefront,
                1 => Heroicon::OutlinedFlag,
                2 => Heroicon::OutlinedIdentification,
                3 => Heroicon::OutlinedFingerPrint,
                4 => Heroicon::OutlinedBanknotes,
                5 => Heroicon::OutlinedCalendarDays,
                6 => Heroicon::OutlinedShoppingBag,
                7 => Heroicon::OutlinedDevicePhoneMobile,
                default => Heroicon::OutlinedCurrencyDollar,
            },
        };
    }

    /**
     * @param  array<string, mixed>  $question
     */
    protected static function buildFieldComponent(array $question): mixed
    {
        $key = 'answers.' . $question['key'];
        $label = (string) ($question['label'] ?? $question['key']);
        $type = (string) ($question['type'] ?? 'text');
        $placeholder = isset($question['placeholder']) ? (string) $question['placeholder'] : null;
        $helperText = isset($question['helper_text']) ? (string) $question['helper_text'] : null;
        $options = is_array($question['options'] ?? null) ? $question['options'] : [];
        $optionVisibleIf = is_array($question['option_visible_if'] ?? null) ? $question['option_visible_if'] : [];
        $required = (bool) ($question['required'] ?? false);

        $resolvedOptions = $optionVisibleIf !== []
            ? static function (Get $get) use ($options, $optionVisibleIf): array {
                $filtered = [];

                foreach ($options as $optionKey => $optionLabel) {
                    $rule = $optionVisibleIf[$optionKey] ?? null;

                    if (is_array($rule) && ! self::matchesVisibilityRule($get, $rule)) {
                        continue;
                    }

                    $filtered[$optionKey] = $optionLabel;
                }

                return $filtered;
            }
            : $options;

        $component = match ($type) {
            'number' => TextInput::make($key)
                ->label($label)
                ->numeric()
                ->placeholder($placeholder ?? 'Ingresa una cantidad...')
                ->live(debounce: 700),

            'textarea' => Textarea::make($key)
                ->label($label)
                ->rows(2)
                ->autosize()
                ->placeholder($placeholder ?? 'Escribe aquí las observaciones...')
                ->live(debounce: 700)
                ->columnSpanFull(),

            'select' => Select::make($key)
                ->label($label)
                ->options($resolvedOptions)
                ->searchable()
                ->placeholder($placeholder ?? 'Seleccione una opción...')
                ->live(),

            'radio' => count($options) <= 4
                ? ToggleButtons::make($key)
                    ->label($label)
                    ->options($resolvedOptions)
                    ->inline()
                    ->grouped(false)
                    ->live()
                    ->columnSpanFull()
                : Radio::make($key)
                    ->label($label)
                    ->options($resolvedOptions)
                    ->columns(['default' => 1, 'md' => 2])
                    ->live()
                    ->columnSpanFull(),

            'checkbox_list' => CheckboxList::make($key)
                ->label($label)
                ->options($resolvedOptions)
                ->columns(['default' => 1, 'md' => 2])
                ->gridDirection('row')
                ->bulkToggleable()
                ->live()
                ->columnSpanFull(),

            'date' => DatePicker::make($key)
                ->label($label)
                ->native(false)
                ->placeholder($placeholder ?? 'Selecciona una fecha...')
                ->live(),

            'toggle' => Toggle::make($key)
                ->label($label)
                ->live(),

            default => TextInput::make($key)
                ->label($label)
                ->placeholder($placeholder ?? 'Escribe una respuesta...')
                ->live(debounce: 700),
        };

        $effectiveHelperText = $helperText ?? $placeholder;

        if ($effectiveHelperText !== null && $effectiveHelperText !== '' && method_exists($component, 'helperText')) {
            $component->helperText(new \Illuminate\Support\HtmlString('<small>' . e($effectiveHelperText) . '</small>'));
        }

        if ($required && method_exists($component, 'required')) {
            $component->required();
        }

        if (isset($question['visible_if']) && is_array($question['visible_if']) && method_exists($component, 'visible')) {
            $rule = $question['visible_if'];
            $targetField = (string) ($rule['field'] ?? '');
            $allowedValues = $rule['in'] ?? [];

            if ($targetField !== '' && is_array($allowedValues) && $allowedValues !== []) {
                $component->visible(static fn (Get $get): bool => self::matchesVisibilityRule($get, $rule));
            }
        }

        return $component;
    }

    /**
     * @param  array<string, mixed>  $rule
     */
    protected static function matchesVisibilityRule(Get $get, array $rule): bool
    {
        $targetField = (string) ($rule['field'] ?? '');
        $allowedValues = $rule['in'] ?? [];

        if ($targetField === '' || ! is_array($allowedValues) || $allowedValues === []) {
            return true;
        }

        $allowedStrings = array_map('strval', $allowedValues);
        $currentValue = $get('answers.' . $targetField);

        if ($currentValue === null || $currentValue === '' || $currentValue === []) {
            return false;
        }

        if (is_array($currentValue)) {
            $currentStrings = array_map('strval', $currentValue);

            return count(array_intersect($currentStrings, $allowedStrings)) > 0;
        }

        return in_array((string) $currentValue, $allowedStrings, true);
    }

    /**
     * @param  array<string, mixed>  $answers
     */
    public static function calculateComplexity(?ClientSurveyTemplate $template, array $answers): string
    {
        if (! $template || ! is_array($template->schema)) {
            return 'Básico';
        }

        $score = 0;
        $sectionsData = $template->schema['sections'] ?? [];

        if (! is_array($sectionsData)) {
            return 'Básico';
        }

        foreach ($sectionsData as $sectionData) {
            $questions = $sectionData['fields'] ?? $sectionData['questions'] ?? [];

            if (! is_array($questions)) {
                continue;
            }

            foreach ($questions as $question) {
                if (! is_array($question) || empty($question['key'])) {
                    continue;
                }

                $key = (string) $question['key'];

                if (! array_key_exists($key, $answers)) {
                    continue;
                }

                $value = $answers[$key];

                if ($value === null || $value === '' || $value === [] || $value === false) {
                    continue;
                }

                $complexityRanges = $question['complexity_ranges'] ?? null;
                $optionWeights = $question['complexity_weights'] ?? null;

                if (is_array($complexityRanges) && is_numeric($value)) {
                    $numericValue = (float) $value;
                    $matchedWeight = 0;
                    $highestMin = null;

                    foreach ($complexityRanges as $range) {
                        if (! is_array($range) || count($range) < 2) {
                            continue;
                        }

                        $min = (float) $range[0];
                        $weight = (int) $range[1];

                        if ($numericValue >= $min && ($highestMin === null || $min > $highestMin)) {
                            $highestMin = $min;
                            $matchedWeight = $weight;
                        }
                    }

                    $score += $matchedWeight;
                } elseif (is_array($optionWeights)) {
                    if (is_array($value)) {
                        foreach ($value as $selected) {
                            $selectedKey = (string) $selected;
                            if (isset($optionWeights[$selectedKey])) {
                                $score += (int) $optionWeights[$selectedKey];
                            }
                        }
                    } else {
                        $selectedKey = (string) $value;
                        if (isset($optionWeights[$selectedKey])) {
                            $score += (int) $optionWeights[$selectedKey];
                        }
                    }
                } elseif (isset($question['complexity_weight'])) {
                    $score += (int) $question['complexity_weight'];
                }
            }
        }

        return match (true) {
            $score >= 35 => 'Enterprise',
            $score >= 22 => 'Avanzado',
            $score >= 10 => 'Intermedio',
            default => 'Básico',
        };
    }

    /**
     * @return array<int, array{title: string, description: ?string, items: array<int, array{label: string, value: string}>}>
     */
    public static function formatSectionsForSummary(ClientSurvey $survey): array
    {
        $template = $survey->template;
        $answers = is_array($survey->answers) ? $survey->answers : [];

        if (! $template || ! is_array($template->schema)) {
            return [];
        }

        $sectionsData = $template->schema['sections'] ?? [];
        $formatted = [];

        foreach ($sectionsData as $sectionData) {
            if (! is_array($sectionData)) {
                continue;
            }

            $questions = $sectionData['fields'] ?? $sectionData['questions'] ?? [];
            $items = [];

            foreach ($questions as $question) {
                if (! is_array($question) || empty($question['key'])) {
                    continue;
                }

                $key = (string) $question['key'];
                $label = (string) ($question['label'] ?? $key);
                $options = is_array($question['options'] ?? null) ? $question['options'] : [];
                $rawValue = $answers[$key] ?? null;

                $items[] = [
                    'label' => $label,
                    'value' => self::formatAnswerValue($rawValue, $options),
                ];
            }

            if ($items === []) {
                continue;
            }

            $formatted[] = [
                'title' => (string) ($sectionData['title'] ?? 'Sección'),
                'description' => isset($sectionData['description']) ? (string) $sectionData['description'] : null,
                'items' => $items,
            ];
        }

        return $formatted;
    }

    /**
     * @param  array<string, string>  $options
     */
    protected static function formatAnswerValue(mixed $value, array $options): string
    {
        if ($value === null || $value === '' || $value === []) {
            return 'Sin respuesta';
        }

        if (is_bool($value)) {
            return $value ? 'Sí' : 'No';
        }

        if (is_array($value)) {
            $labels = array_map(
                static fn ($item): string => (string) ($options[(string) $item] ?? $item),
                $value
            );

            return implode(', ', array_filter($labels, static fn (string $v): bool => $v !== ''));
        }

        $stringKey = (string) $value;

        return (string) ($options[$stringKey] ?? $stringKey);
    }

    public static function buildMarkdownSummary(ClientSurvey $survey): string
    {
        $client = $survey->prospectClient;
        $template = $survey->template;
        $statusLabel = ClientSurvey::STATUS_LABELS[$survey->status] ?? $survey->status;
        $sections = self::formatSectionsForSummary($survey);

        $lines = [
            '# ' . $survey->title,
            '',
            '## Datos Generales',
            '- **Cliente:** ' . ($client?->name ?? 'N/A'),
            '- **Contacto:** ' . ($client?->contact_name ?: 'N/A'),
            '- **Teléfono / WhatsApp:** ' . ($client?->phone ?: 'N/A'),
            '- **Correo:** ' . ($client?->email ?: 'N/A'),
            '- **Ciudad / País:** ' . trim(($client?->city ?: '') . ' ' . ($client?->country ? "({$client->country})" : '')) ?: 'N/A',
            '- **Plantilla:** ' . ($template?->name ?? 'N/A'),
            '- **Estado:** ' . $statusLabel,
            '- **Complejidad estimada:** ' . ($survey->complexity_level ?? 'Básico'),
            '- **Fecha de actualización:** ' . ($survey->updated_at?->format('d/m/Y H:i') ?? now()->format('d/m/Y H:i')),
            '',
        ];

        foreach ($sections as $section) {
            $lines[] = '## ' . $section['title'];

            if (! empty($section['description'])) {
                $lines[] = '_' . $section['description'] . '_';
            }

            $lines[] = '';

            foreach ($section['items'] as $item) {
                $lines[] = '- **' . $item['label'] . ':** ' . $item['value'];
            }

            $lines[] = '';
        }

        if (! empty($survey->internal_notes)) {
            $lines[] = '## Notas Internas para Presupuesto';
            $lines[] = '';
            $lines[] = (string) $survey->internal_notes;
            $lines[] = '';
        }

        return implode("\n", $lines);
    }

    /**
     * Genera el JSON estructurado de la encuesta listo para copiar y calcular presupuesto.
     */
    public static function buildQuoteJson(ClientSurvey $survey): string
    {
        $survey->loadMissing(['template', 'prospectClient']);

        $template = $survey->template;
        $client = $survey->prospectClient;
        $rawAnswers = is_array($survey->answers) ? $survey->answers : [];
        $sectionsOutput = [];

        foreach (($template?->schema['sections'] ?? []) as $sectionData) {
            if (! is_array($sectionData)) {
                continue;
            }

            $sectionAnswers = [];

            foreach (($sectionData['fields'] ?? $sectionData['questions'] ?? []) as $question) {
                if (! is_array($question) || empty($question['key'])) {
                    continue;
                }

                $key = (string) $question['key'];
                $rawValue = $rawAnswers[$key] ?? null;

                if ($rawValue === null || $rawValue === '' || $rawValue === [] || $rawValue === false) {
                    continue;
                }

                $options = is_array($question['options'] ?? null) ? $question['options'] : [];

                $sectionAnswers[$key] = [
                    'label' => (string) ($question['label'] ?? $key),
                    'value' => self::formatAnswerValue($rawValue, $options),
                    'raw' => $rawValue,
                ];
            }

            if ($sectionAnswers !== []) {
                $sectionsOutput[] = [
                    'group' => $sectionData['group'] ?? null,
                    'title' => (string) ($sectionData['title'] ?? 'Sección'),
                    'answers' => $sectionAnswers,
                ];
            }
        }

        $payload = [
            'survey' => [
                'id' => $survey->getKey(),
                'title' => $survey->title,
                'status' => ClientSurvey::STATUS_LABELS[$survey->status] ?? $survey->status,
                'complexity_level' => $survey->complexity_level ?? 'Básico',
                'updated_at' => $survey->updated_at?->toIso8601String(),
            ],
            'client' => $client ? [
                'name' => $client->name,
                'contact_name' => $client->contact_name,
                'phone' => $client->phone,
                'email' => $client->email,
                'city' => $client->city,
                'country' => $client->country,
                'industry' => $client->industry,
            ] : null,
            'template' => $template ? [
                'name' => $template->name,
                'slug' => $template->slug,
                'industry' => $template->industry,
            ] : null,
            'sections' => $sectionsOutput,
            'internal_notes' => $survey->internal_notes,
        ];

        return (string) json_encode(
            $payload,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    }
}
