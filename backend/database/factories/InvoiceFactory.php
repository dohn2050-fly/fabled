<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Shipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $issuedOn = $this->faker->dateTimeBetween('-180 days', 'now');
        $dueOn = (clone $issuedOn);
        $dueOn->modify('+'.random_int(15, 45).' days');

        $subtotal = random_int(50_00, 50_000_00);
        $tax = (int) round($subtotal * 0.05);
        $total = $subtotal + $tax;

        return [
            'customer_id' => Customer::factory(),
            'shipment_id' => $this->faker->boolean(70) ? Shipment::factory() : null,
            'number' => 'INV-'.$this->faker->unique()->numerify('######'),
            'issued_on' => $issuedOn,
            'due_on' => $dueOn,
            'subtotal_cents' => $subtotal,
            'tax_cents' => $tax,
            'total_cents' => $total,
            'status' => $this->faker->randomElement(['sent', 'paid', 'overdue', 'void']),
        ];
    }
}

