<?php

namespace App\Domain\Surveys\Models;

use App\Domain\Surveys\Services\SurveySchemaBuilder;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ClientSurvey extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_QUOTED = 'quoted';

    public const STATUS_LABELS = [
        self::STATUS_DRAFT => 'Borrador',
        self::STATUS_IN_PROGRESS => 'En progreso',
        self::STATUS_COMPLETED => 'Completada',
        self::STATUS_QUOTED => 'Presupuestada',
    ];

    protected $fillable = [
        'public_token',
        'public_enabled',
        'template_id',
        'prospect_client_id',
        'created_by',
        'title',
        'status',
        'complexity_level',
        'answers',
        'internal_notes',
        'completed_at',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'public_enabled' => 'boolean',
            'completed_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ClientSurvey $survey): void {
            if (empty($survey->public_token)) {
                $survey->public_token = Str::random(40);
            }

            if ($survey->public_enabled === null) {
                $survey->public_enabled = true;
            }
        });

        static::saving(function (ClientSurvey $survey): void {
            if (empty($survey->created_by) && auth()->check()) {
                $survey->created_by = auth()->id();
            }

            $template = $survey->template;
            if (! $template && $survey->template_id) {
                $template = ClientSurveyTemplate::find($survey->template_id);
            }

            $survey->complexity_level = SurveySchemaBuilder::calculateComplexity(
                $template,
                is_array($survey->answers) ? $survey->answers : []
            );

            if ($survey->status === self::STATUS_COMPLETED && $survey->completed_at === null) {
                $survey->completed_at = now();
            }
        });
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(ClientSurveyTemplate::class, 'template_id');
    }

    public function prospectClient(): BelongsTo
    {
        return $this->belongsTo(ProspectClient::class, 'prospect_client_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(ClientQuote::class, 'client_survey_id');
    }

    public function getPublicUrl(): string
    {
        return route('public.client-surveys.show', ['token' => $this->public_token]);
    }

    public function getWhatsappShareUrl(): string
    {
        $digits = preg_replace('/\D+/', '', (string) ($this->prospectClient?->phone ?? '')) ?? '';
        $clientName = $this->prospectClient?->contact_name ?: $this->prospectClient?->name;
        $greeting = $clientName ? "Hola {$clientName}," : 'Hola,';

        $message = "{$greeting} te comparto el enlace para completar el cuestionario de requerimientos ({$this->title}). Puedes llenarlo a tu ritmo y tu progreso se guarda automáticamente: {$this->getPublicUrl()}";

        $baseUrl = $digits !== '' ? "https://wa.me/{$digits}" : 'https://wa.me/';

        return $baseUrl . '?text=' . rawurlencode($message);
    }
}
