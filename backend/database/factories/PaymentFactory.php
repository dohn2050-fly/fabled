<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'paid_on' => $this->faker->dateTimeBetween('-180 days', 'now'),
            'amount_cents' => random_int(10_00, 50_000_00),
            'method' => $this->faker->randomElement(['ach', 'card', 'wire']),
            'reference' => strtoupper($this->faker->bothify('PAY-????-####')),
        ];
    }
}

