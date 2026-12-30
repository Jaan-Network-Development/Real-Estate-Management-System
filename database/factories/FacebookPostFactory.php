<?php

namespace Database\Factories;

use App\Models\FacebookPost;
use App\Models\Property;
use Database\Factories\Concerns\BelongsToDefaultAgency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FacebookPost>
 */
class FacebookPostFactory extends Factory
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
            'property_id' => Property::factory(),
            'caption' => fake()->paragraph(2),
            'hashtags' => '#SriLankaRealEstate, #PropertyAgentPro',
            'image_paths' => null,
            'status' => 'draft',
            'scheduled_at' => null,
            'published_at' => null,
            'reach' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => 'published',
            'published_at' => fake()->dateTimeBetween('-2 months', 'now'),
            'reach' => fake()->numberBetween(400, 6000),
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn () => [
            'status' => 'scheduled',
            'scheduled_at' => fake()->dateTimeBetween('now', '+2 weeks'),
            'reach' => null,
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn () => [
            'status' => 'failed',
            'scheduled_at' => fake()->dateTimeBetween('-1 week', 'now'),
            'reach' => null,
        ]);
    }
}
