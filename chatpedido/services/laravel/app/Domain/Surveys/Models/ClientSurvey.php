<?php

namespace App\Domain\Surveys\Models;

use App\Domain\Surveys\Services\SurveySchemaBuilder;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'template_id',
        'prospect_client_id',
        'created_by',
        'title',
        'status',
        'complexity_level',
        'answers',
        'internal_notes',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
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
}
