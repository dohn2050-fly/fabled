<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Shipment;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shipment>
 */
class ShipmentFactory extends Factory
{
    protected $model = Shipment::class;

    public function definition(): array
    {
        $scheduledPickup = $this->faker->dateTimeBetween('-120 days', '+30 days');
        $scheduledDropoff = (clone $scheduledPickup);
        $scheduledDropoff->modify('+'.random_int(6, 48).' hours');

        $status = $this->faker->randomElement(['planned', 'in_transit', 'delivered', 'cancelled']);

        $pickedUpAt = null;
        $deliveredAt = null;

        if ($status === 'in_transit' || $status === 'delivered') {
            $pickedUpAt = (clone $scheduledPickup);
            $pickedUpAt->modify('+'.random_int(0, 6).' hours');
        }

        if ($status === 'delivered') {
            $deliveredAt = (clone $scheduledDropoff);
            $deliveredAt->modify('+'.random_int(-4, 10).' hours');
        }

        return [
            'customer_id' => Customer::factory(),
            'vehicle_id' => $this->faker->boolean(85) ? Vehicle::factory() : null,
            'reference' => 'SHP-'.$this->faker->unique()->numerify('######'),
            'origin_city' => $this->faker->city(),
            'origin_province' => $this->faker->randomElement(['AB', 'BC', 'SK', 'MB', 'ON']),
            'destination_city' => $this->faker->city(),
            'destination_province' => $this->faker->randomElement(['AB', 'BC', 'SK', 'MB', 'ON']),
            'scheduled_pickup_at' => $scheduledPickup,
            'scheduled_dropoff_at' => $scheduledDropoff,
            'picked_up_at' => $pickedUpAt,
            'delivered_at' => $deliveredAt,
            'status' => $status,
            'distance_km' => $this->faker->randomFloat(2, 10, 2200),
        ];
    }
}

