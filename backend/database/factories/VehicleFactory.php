<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        $types = ['truck', 'van', 'car'];
        $statuses = ['active', 'maintenance', 'retired'];

        return [
            'unit_number' => 'UNIT-'.$this->faker->unique()->numerify('####'),
            'type' => $this->faker->randomElement($types),
            'plate' => strtoupper($this->faker->bothify('???-####')),
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}

