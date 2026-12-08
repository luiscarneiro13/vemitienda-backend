<?php

namespace App\Domain\Catalog\Models;

use App\Core\Support\TenantModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentMethod extends TenantModel
{
    use HasFactory;

    public const TYPES = [
        'pago_movil' => 'Pago Móvil',
        'bank_transfer' => 'Transferencia Bancaria',
        'zelle' => 'Zelle',
        'binance' => 'Binance Pay',
        'paypal' => 'PayPal',
        'cash' => 'Efectivo',
        'pos' => 'Punto de Venta',
        'other' => 'Otro',
    ];

    protected $table = 'payment_methods';

    protected $fillable = [
        'company_id',
        'type',
        'label',
        'currency',
        'details',
        'instructions',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'details' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? (string) $this->type;
    }

    /**
     * @return list<array{label: string, value: string, copyable: bool}>
     */
    public function formattedFields(): array
    {
        $details = is_array($this->details) ? $this->details : [];

        if (in_array($this->type, ['cash', 'pos'], true)) {
            return [];
        }

        if ($this->type === 'other') {
            return $this->formatOtherFields($details);
        }

        $fieldMap = match ($this->type) {
            'pago_movil' => [
                'bank' => 'Banco',
                'phone' => 'Teléfono',
                'document_id' => 'Cédula / RIF',
                'holder' => 'Titular',
            ],
            'bank_transfer' => [
                'bank' => 'Banco',
                'account_type' => 'Tipo de cuenta',
                'account_number' => 'Nro. de cuenta',
                'document_id' => 'Cédula / RIF',
                'holder' => 'Titular',
            ],
            'zelle' => [
                'email_or_phone' => 'Correo / Teléfono',
                'holder' => 'Titular',
            ],
            'binance' => [
                'pay_id' => 'Binance / Pay ID',
                'email' => 'Correo',
                'alias' => 'Alias',
            ],
            'paypal' => [
                'email_or_link' => 'Correo / Usuario',
                'holder' => 'Titular',
            ],
            default => [],
        };

        $fields = [];

        foreach ($fieldMap as $key => $label) {
            $raw = $details[$key] ?? null;

            if (! is_scalar($raw)) {
                continue;
            }

            $value = trim((string) $raw);

            if ($value === '') {
                continue;
            }

            $fields[] = [
                'label' => $label,
                'value' => $value,
                'copyable' => true,
            ];
        }

        return $fields;
    }

    public function copyAllText(): string
    {
        $copyableFields = array_values(array_filter(
            $this->formattedFields(),
            static fn (array $field): bool => (bool) ($field['copyable'] ?? false)
        ));

        if ($copyableFields === []) {
            return '';
        }

        $lines = array_map(
            static fn (array $field): string => "{$field['label']}: {$field['value']}",
            $copyableFields
        );

        return "{$this->label}\n".implode("\n", $lines);
    }

    /**
     * @param  array<string, mixed>  $details
     * @return list<array{label: string, value: string, copyable: bool}>
     */
    private function formatOtherFields(array $details): array
    {
        $fields = [];

        if (isset($details['custom_fields']) && is_array($details['custom_fields'])) {
            foreach ($details['custom_fields'] as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $label = trim((string) ($item['label'] ?? ''));
                $value = trim((string) ($item['value'] ?? ''));

                if ($label === '' || $value === '') {
                    continue;
                }

                $fields[] = [
                    'label' => $label,
                    'value' => $value,
                    'copyable' => true,
                ];
            }

            return $fields;
        }

        foreach ($details as $key => $raw) {
            if (! is_string($key) || ! is_scalar($raw)) {
                continue;
            }

            $label = trim($key);
            $value = trim((string) $raw);

            if ($label === '' || $value === '') {
                continue;
            }

            $fields[] = [
                'label' => $label,
                'value' => $value,
                'copyable' => true,
            ];
        }

        return $fields;
    }
}
