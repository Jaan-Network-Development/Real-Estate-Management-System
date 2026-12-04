<?php

namespace Database\Factories;

use App\Models\Location;
use Database\Factories\Concerns\BelongsToDefaultAgency;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Location>
 */
class LocationFactory extends Factory
{
    use BelongsToDefaultAgency;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->city();

        return [
            'agency_id' => $this->defaultAgency(),
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}
