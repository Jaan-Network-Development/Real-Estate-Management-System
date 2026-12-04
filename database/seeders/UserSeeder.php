<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Tenancy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedUser(
            ['email' => 'admin@jaanestates.test'],
            [
                'name' => 'Nuwan Perera',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'color' => '#7C3AED',
                'is_active' => true,
            ]
        );

        $agents = [
            ['name' => 'Ashan Jayasuriya', 'email' => 'ashan@jaanestates.test', 'color' => '#0B6B4F'],
            ['name' => 'Dilani Fernando', 'email' => 'dilani@jaanestates.test', 'color' => '#1D6FA5'],
            ['name' => 'Tharushi Bandara', 'email' => 'tharushi@jaanestates.test', 'color' => '#C2703F'],
            ['name' => 'Rizwan Farook', 'email' => 'rizwan@jaanestates.test', 'color' => '#B4780D'],
            ['name' => 'Sanduni Gunawardena', 'email' => 'sanduni@jaanestates.test', 'color' => '#0E7490'],
        ];

        foreach ($agents as $agent) {
            $this->seedUser(
                ['email' => $agent['email']],
                [
                    'name' => $agent['name'],
                    'password' => Hash::make('password'),
                    'role' => 'agent',
                    'color' => $agent['color'],
                    'is_active' => true,
                ]
            );
        }
    }

    /**
     * @param  array<string, string>  $match
     * @param  array<string, mixed>  $attributes
     */
    private function seedUser(array $match, array $attributes): void
    {
        $user = User::query()->firstOrNew($match);

        if (! $user->exists) {
            $user->fill($attributes)->forceFill(['agency_id' => Tenancy::id(), 'email_verified_at' => now()])->save();
        }
    }
}
