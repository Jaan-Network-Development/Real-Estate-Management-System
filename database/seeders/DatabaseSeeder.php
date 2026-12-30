<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Plan;
use App\Support\Tenancy;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('The demo seeders create accounts with known passwords and must not run in production.');
        }

        $agency = Agency::query()->firstOrCreate(
            ['name' => 'Property Agent Pro'],
            ['plan_id' => Plan::query()->where('name', 'Enterprise')->value('id')]
        );

        Tenancy::run($agency->id, fn () => $this->call([
            LocationSeeder::class,
            CategorySeeder::class,
            AmenitySeeder::class,
            UserSeeder::class,
            PropertySeeder::class,
            CustomerSeeder::class,
            BookingSeeder::class,
            InquirySeeder::class,
            FacebookAccountSeeder::class,
            FacebookPostSeeder::class,
            RolePermissionSeeder::class,
            SettingSeeder::class,
        ]));
    }
}
