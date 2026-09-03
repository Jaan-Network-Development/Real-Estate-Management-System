<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customerIds = Customer::query()->pluck('id')->all();
        $propertyIds = Property::query()->pluck('id')->all();
        $agentIds = User::query()->where('role', 'agent')->pluck('id')->all();

        $statuses = $this->shuffledPool([
            'pending' => 14,
            'confirmed' => 98,
            'completed' => 10,
            'cancelled' => 4,
            'noshow' => 2,
        ]);

        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        foreach ($statuses as $status) {
            $slotHour = fake()->randomElement([9, 10, 11, 12, 14, 15, 16, 17]);
            $slotMinute = fake()->randomElement([0, 30]);

            $scheduledAt = fake()->boolean(85)
                ? fake()->dateTimeBetween($monthStart, min($monthEnd, Carbon::now()->addWeek()))
                : fake()->dateTimeBetween('-2 months', '+3 weeks');

            Booking::factory()->create([
                'customer_id' => fake()->randomElement($customerIds),
                'property_id' => fake()->randomElement($propertyIds),
                'agent_id' => fake()->randomElement($agentIds),
                'scheduled_at' => Carbon::instance($scheduledAt)->setTime($slotHour, $slotMinute),
                'status' => $status,
            ]);
        }
    }

    /**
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
