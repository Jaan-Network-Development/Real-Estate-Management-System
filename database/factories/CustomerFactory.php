<?php

namespace Database\Factories;

use App\Models\Customer;
use Database\Factories\Concerns\BelongsToDefaultAgency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    use BelongsToDefaultAgency;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'agency_id' => $this->defaultAgency(),
            'name' => fake()->name(),
            'email' => fake()->boolean(80) ? fake()->unique()->safeEmail() : null,
            'phone' => fake()->numerify('07########'),
        ];
    }
}
