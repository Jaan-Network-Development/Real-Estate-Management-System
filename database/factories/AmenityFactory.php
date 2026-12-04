<?php

namespace Database\Factories;

use App\Models\Amenity;
use Database\Factories\Concerns\BelongsToDefaultAgency;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Amenity>
 */
class AmenityFactory extends Factory
{
    use BelongsToDefaultAgency;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->word();

        return [
            'agency_id' => $this->defaultAgency(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'icon' => null,
        ];
    }
}
