<?php

namespace Database\Seeders;

use App\Models\FacebookPost;
use App\Models\Property;
use Illuminate\Database\Seeder;

class FacebookPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $propertyIds = Property::query()->pluck('id')->all();

        $states = array_merge(
            array_fill(0, 10, 'published'),
            array_fill(0, 6, 'scheduled'),
            array_fill(0, 2, 'failed'),
        );
        shuffle($states);

        foreach ($states as $state) {
            FacebookPost::factory()
                ->{$state}()
                ->create(['property_id' => fake()->randomElement($propertyIds)]);
        }
    }
}
