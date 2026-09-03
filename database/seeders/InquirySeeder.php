<?php

namespace Database\Seeders;

use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $propertyIds = Property::query()->pluck('id')->all();

        $statuses = array_merge(
            array_fill(0, 12, 'unattended'),
            array_fill(0, 18, 'new'),
            array_fill(0, 17, 'attended'),
        );
        shuffle($statuses);

        foreach ($statuses as $status) {
            Inquiry::factory()->create([
                'property_id' => fake()->randomElement($propertyIds),
                'status' => $status,
            ]);
        }
    }
}
