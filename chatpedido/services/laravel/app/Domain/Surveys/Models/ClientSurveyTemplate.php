<?php

namespace App\Domain\Surveys\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientSurveyTemplate extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'industry',
        'description',
        'schema',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'schema' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function surveys(): HasMany
    {
        return $this->hasMany(ClientSurvey::class, 'template_id');
    }
}
