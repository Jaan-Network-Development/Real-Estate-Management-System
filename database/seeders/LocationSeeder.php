<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            'Colombo 03', 'Nugegoda', 'Malabe', 'Battaramulla', 'Kandy',
            'Ja-Ela', 'Kurunegala', 'Negombo', 'Galle', 'Jaffna',
            'Matara', 'Kalutara', 'Gampaha',
        ];

        foreach ($cities as $city) {
            Location::query()->firstOrCreate(
                ['slug' => Str::slug($city)],
                ['name' => $city]
            );
        }
    }
}
