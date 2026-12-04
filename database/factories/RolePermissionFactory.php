<?php

namespace Database\Factories;

use App\Models\RolePermission;
use Database\Factories\Concerns\BelongsToDefaultAgency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RolePermission>
 */
class RolePermissionFactory extends Factory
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
            'role' => fake()->randomElement(['admin', 'agent']),
            'permission_key' => fake()->unique()->slug(2),
            'allowed' => true,
        ];
    }
}
