<?php

namespace Database\Factories;

use App\Models\FacebookAccount;
use Database\Factories\Concerns\BelongsToDefaultAgency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FacebookAccount>
 */
class FacebookAccountFactory extends Factory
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
            'page_name' => 'Property Agent Pro',
            'follower_count' => fake()->numberBetween(5000, 30000),
            'connected' => true,
        ];
    }
}
