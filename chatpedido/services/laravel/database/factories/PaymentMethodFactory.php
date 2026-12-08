<?php

namespace Database\Factories;

use App\Core\Companies\Models\Company;
use App\Domain\Catalog\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentMethod>
 */
class PaymentMethodFactory extends Factory
{
    protected $model = PaymentMethod::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'type' => 'pago_movil',
            'label' => 'Pago Móvil '.$this->faker->company(),
            'currency' => 'VES',
            'details' => [
                'bank' => 'Banesco',
                'phone' => '0414'.$this->faker->numerify('#######'),
                'document_id' => 'V-'.$this->faker->numerify('########'),
                'holder' => $this->faker->name(),
            ],
            'instructions' => null,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
