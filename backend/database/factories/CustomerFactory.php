<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        $industries = ['automotive', 'finance', 'transportation', 'sports', 'retail'];
        $statuses = ['active', 'on_hold', 'inactive'];

        return [
            'name' => $this->faker->company(),
            'industry' => $this->faker->randomElement($industries),
            'email' => $this->faker->companyEmail(),
            'phone' => $this->faker->phoneNumber(),
            'city' => $this->faker->city(),
            'province' => $this->faker->randomElement(['AB', 'BC', 'SK', 'MB', 'ON']),
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}

