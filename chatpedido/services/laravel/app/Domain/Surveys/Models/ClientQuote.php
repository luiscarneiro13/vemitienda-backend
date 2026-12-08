<?php

namespace App\Domain\Surveys\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientQuote extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SENT = 'sent';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_EXPIRED = 'expired';

    public const STATUS_LABELS = [
        self::STATUS_DRAFT => 'Borrador',
        self::STATUS_SENT => 'Enviada',
        self::STATUS_APPROVED => 'Aprobada',
        self::STATUS_REJECTED => 'Rechazada',
        self::STATUS_EXPIRED => 'Vencida',
    ];

    public const COMMERCIAL_MODEL_LABELS = [
        'medida' => 'Desarrollo a medida',
        'hibrido' => 'Híbrido (setup + mensualidad)',
        'saas' => 'Suscripción mensual (SaaS)',
    ];

    protected $fillable = [
        'quote_number',
        'client_survey_id',
        'prospect_client_id',
        'created_by',
        'title',
        'status',
        'commercial_model',
        'hourly_rate',
        'discount_pct',
        'monthly_support_fee',
        'total_hours',
        'total_weeks',
        'subtotal',
        'discount_amount',
        'total',
        'phases',
        'external_costs',
        'warnings',
        'payment_terms',
        'valid_until',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'phases' => 'array',
            'external_costs' => 'array',
            'warnings' => 'array',
            'valid_until' => 'date',
            'hourly_rate' => 'float',
            'discount_pct' => 'float',
            'monthly_support_fee' => 'float',
            'total_hours' => 'float',
            'total_weeks' => 'float',
            'subtotal' => 'float',
            'discount_amount' => 'float',
            'total' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ClientQuote $quote): void {
            if (empty($quote->quote_number)) {
                $quote->quote_number = static::generateNextQuoteNumber();
            }

            if (empty($quote->created_by) && auth()->check()) {
                $quote->created_by = auth()->id();
            }

            if ($quote->valid_until === null) {
                $quote->valid_until = now()->addDays(15);
            }
        });

        static::saving(function (ClientQuote $quote): void {
            $quote->recalculateTotals();
        });
    }

    public static function generateNextQuoteNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "COT-{$year}-";

        $lastNumber = static::query()
            ->where('quote_number', 'like', $prefix . '%')
            ->orderByDesc('quote_number')
            ->value('quote_number');

        $nextSequence = 1;
        if (is_string($lastNumber) && str_starts_with($lastNumber, $prefix)) {
            $numericPart = (int) substr($lastNumber, strlen($prefix));
            $nextSequence = $numericPart + 1;
        }

        return $prefix . str_pad((string) $nextSequence, 3, '0', STR_PAD_LEFT);
    }

    /**
     * @param  array<int|string, mixed>  $phases
     * @return array{total_hours: float, total_weeks: float, subtotal: float, discount_amount: float, total: float}
     */
    public static function calculateTotalsFromState(
        array $phases,
        float $hourlyRate,
        float $discountPct
    ): array {
        $totalHours = 0.0;
        $totalWeeks = 0.0;

        foreach ($phases as $phase) {
            if (! is_array($phase)) {
                continue;
            }

            $phaseIncluded = array_key_exists('included', $phase)
                ? filter_var($phase['included'], FILTER_VALIDATE_BOOLEAN)
                : true;

            if (! $phaseIncluded) {
                continue;
            }

            $phaseHours = 0.0;
            $items = is_array($phase['items'] ?? null) ? $phase['items'] : [];

            foreach ($items as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $itemIncluded = array_key_exists('included', $item)
                    ? filter_var($item['included'], FILTER_VALIDATE_BOOLEAN)
                    : true;

                if (! $itemIncluded) {
                    continue;
                }

                $phaseHours += max(0.0, (float) ($item['hours'] ?? 0));
            }

            $totalHours += $phaseHours;

            if ($phaseHours > 0) {
                $totalWeeks += max(0.0, (float) ($phase['weeks'] ?? 0));
            }
        }

        $safeHourlyRate = max(0.0, $hourlyRate);
        $safeDiscountPct = min(100.0, max(0.0, $discountPct));

        $totalHours = round($totalHours, 2);
        $totalWeeks = round($totalWeeks, 1);
        $subtotal = round($totalHours * $safeHourlyRate, 2);
        $discountAmount = round($subtotal * ($safeDiscountPct / 100), 2);
        $total = round(max(0.0, $subtotal - $discountAmount), 2);

        return [
            'total_hours' => $totalHours,
            'total_weeks' => $totalWeeks,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total' => $total,
        ];
    }

    public function recalculateTotals(): void
    {
        $totals = static::calculateTotalsFromState(
            is_array($this->phases) ? $this->phases : [],
            (float) ($this->hourly_rate ?? 10.0),
            (float) ($this->discount_pct ?? 0.0)
        );

        $this->total_hours = $totals['total_hours'];
        $this->total_weeks = $totals['total_weeks'];
        $this->subtotal = $totals['subtotal'];
        $this->discount_amount = $totals['discount_amount'];
        $this->total = $totals['total'];
    }

    public function survey(): BelongsTo
    {
        return $this->belongsTo(ClientSurvey::class, 'client_survey_id');
    }

    public function prospectClient(): BelongsTo
    {
        return $this->belongsTo(ProspectClient::class, 'prospect_client_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
