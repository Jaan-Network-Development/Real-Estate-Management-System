<?php

namespace Database\Factories;

use App\Models\FacebookAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FacebookAccount>
 */
class FacebookAccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'page_name' => 'JAAN Estates',
            'follower_count' => fake()->numberBetween(5000, 30000),
            'connected' => true,
        ];
    }
}
