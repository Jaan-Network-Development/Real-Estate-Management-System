<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Property;
use App\Models\User;
use Database\Factories\Concerns\BelongsToDefaultAgency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    use BelongsToDefaultAgency;

    private static int $sequence = 1854;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['house', 'land', 'apartment', 'commercial']);
        $isLand = $type === 'land';
        $bedrooms = in_array($type, ['house', 'apartment'], true) ? fake()->numberBetween(1, 5) : null;
        $bathrooms = $bedrooms !== null ? fake()->numberBetween(1, $bedrooms) : null;

        return [
            'agency_id' => $this->defaultAgency(),
            'reference_code' => 'REF-'.self::$sequence++,
            'title' => $isLand
                ? 'Land, '.fake()->numberBetween(6, 40).' perches'
                : ($bedrooms !== null ? "{$bedrooms}BR ".ucfirst($type) : 'Commercial Unit'),
            'type' => $type,
            'location_id' => Location::factory(),
            'size_value' => $isLand ? fake()->numberBetween(6, 40) : fake()->numberBetween(600, 4500),
            'size_unit' => $isLand ? 'perches' : 'sqft',
            'price' => fake()->numberBetween(9, 220) * 1_000_000,
            'status' => fake()->randomElement(['available', 'reserved', 'sold']),
            'bedrooms' => $bedrooms,
            'bathrooms' => $bathrooms,
            'agent_id' => User::factory(),
            'listed_date' => fake()->dateTimeBetween('-11 months', 'now'),
            'sold_at' => null,
            'description' => fake()->paragraph(),
            'cover_image' => null,
        ];
    }

    public function available(): static
    {
        return $this->state(fn () => ['status' => 'available', 'sold_at' => null]);
    }

    public function reserved(): static
    {
        return $this->state(fn () => ['status' => 'reserved', 'sold_at' => null]);
    }

    public function sold(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sold',
            'sold_at' => fake()->dateTimeBetween($attributes['listed_date'] ?? '-6 months', 'now'),
        ]);
    }
}
