<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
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
        ]);
    }
}
