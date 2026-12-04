<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Property;
use App\Models\User;
use Database\Factories\Concerns\BelongsToDefaultAgency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    use BelongsToDefaultAgency;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $slotHour = fake()->randomElement([9, 10, 11, 12, 14, 15, 16, 17]);

        return [
            'agency_id' => $this->defaultAgency(),
            'customer_id' => Customer::factory(),
            'property_id' => Property::factory(),
            'agent_id' => User::factory(),
            'scheduled_at' => fake()->dateTimeBetween('-2 months', '+3 weeks')->setTime($slotHour, fake()->randomElement([0, 30])),
            'channel' => fake()->randomElement(['app', 'portal', 'phone']),
            'status' => 'pending',
            'notes' => fake()->boolean(30) ? fake()->sentence() : null,
        ];
    }

    public function status(string $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
