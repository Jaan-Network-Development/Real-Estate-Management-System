<?php

namespace Database\Seeders;

use App\Models\FacebookAccount;
use Illuminate\Database\Seeder;

class FacebookAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FacebookAccount::query()->firstOrCreate([], [
            'page_name' => 'Property Agent Pro',
            'follower_count' => 24800,
            'connected' => true,
        ]);
    }
}
