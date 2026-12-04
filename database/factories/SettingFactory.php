<?php

namespace Database\Factories;

use App\Models\Setting;
use Database\Factories\Concerns\BelongsToDefaultAgency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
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
            'key' => fake()->unique()->slug(2),
            'value' => fake()->word(),
        ];
    }
}
