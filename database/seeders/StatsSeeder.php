<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('stats')->insert([
            'total_battles' => 1284,
            'active_players' => 348,
            'gold_earned' => 82400,
            'win_rate' => 74.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}