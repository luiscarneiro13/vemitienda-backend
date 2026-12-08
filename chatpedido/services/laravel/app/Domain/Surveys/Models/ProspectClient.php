<?php

namespace App\Domain\Surveys\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProspectClient extends Model
{
    protected $fillable = [
        'name',
        'contact_name',
        'phone',
        'email',
        'city',
        'country',
        'industry',
        'notes',
        'created_by',
    ];

    protected static function booted(): void
    {
        static::creating(function (ProspectClient $client): void {
            if (empty($client->created_by) && auth()->check()) {
                $client->created_by = auth()->id();
            }
        });
    }

    public function surveys(): HasMany
    {
        return $this->hasMany(ClientSurvey::class, 'prospect_client_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
