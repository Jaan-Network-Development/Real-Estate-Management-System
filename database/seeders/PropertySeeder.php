<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Category;
use App\Models\Location;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locationIds = Location::query()->pluck('id')->all();
        $agentIds = User::query()->where('role', 'agent')->pluck('id')->all();
        $categoryIds = Category::query()->pluck('id')->all();
        $amenityIds = Amenity::query()->pluck('id')->all();

        // Marginal distributions (each independently sums to 348, matching the
        // mockup's Dashboard KPI and Reports > Property Status breakdowns).
        $types = $this->shuffledPool(['land' => 142, 'house' => 96, 'apartment' => 74, 'commercial' => 36]);
        $statuses = $this->shuffledPool(['available' => 210, 'reserved' => 58, 'sold' => 80]);

        for ($i = 0; $i < 348; $i++) {
            $type = $types[$i];
            $status = $statuses[$i];
            $isLand = $type === 'land';
            $bedrooms = in_array($type, ['house', 'apartment'], true) ? fake()->numberBetween(1, 5) : null;
            $bathrooms = $bedrooms !== null ? fake()->numberBetween(1, $bedrooms) : null;
            $location = Location::query()->find(fake()->randomElement($locationIds));
            $listedDate = fake()->dateTimeBetween('-11 months', 'now');

            $property = Property::factory()
                ->state([
                    'title' => $isLand
                        ? 'Land, '.fake()->numberBetween(6, 40).' perches'
                        : ($bedrooms !== null ? "{$bedrooms}BR ".ucfirst($type).', '.$location->name : 'Commercial Unit, '.$location->name),
                    'type' => $type,
                    'location_id' => $location->id,
                    'status' => $status,
                    'bedrooms' => $bedrooms,
                    'bathrooms' => $bathrooms,
                    'agent_id' => fake()->randomElement($agentIds),
                    'listed_date' => $listedDate,
                    'sold_at' => $status === 'sold' ? fake()->dateTimeBetween($listedDate, 'now') : null,
                ])
                ->create();

            $property->categories()->attach(fake()->randomElements($categoryIds, fake()->numberBetween(1, 3)));
            $property->amenities()->attach(fake()->randomElements($amenityIds, fake()->numberBetween(2, 5)));
        }
    }

    /**
     * Build a shuffled array of `sum(counts)` labels, respecting exact counts per label.
     *
     * @param  array<string, int>  $counts
     * @return array<int, string>
     */
    private function shuffledPool(array $counts): array
    {
        $pool = [];

        foreach ($counts as $label => $count) {
            $pool = array_merge($pool, array_fill(0, $count, $label));
        }

        shuffle($pool);

        return $pool;
    }
}
