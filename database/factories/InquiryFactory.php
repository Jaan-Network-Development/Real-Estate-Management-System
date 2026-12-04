<?php

namespace Database\Factories;

use App\Models\Inquiry;
use App\Models\Property;
use Database\Factories\Concerns\BelongsToDefaultAgency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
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
            'contact' => fake()->boolean(70) ? fake()->safeEmail() : fake()->numerify('07########'),
            'property_id' => Property::factory(),
            'status' => 'new',
            'message' => fake()->boolean(60) ? fake()->sentence() : null,
        ];
    }
}
