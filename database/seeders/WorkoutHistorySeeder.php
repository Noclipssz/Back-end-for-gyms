<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkoutHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\WorkoutHistory::create(['user_id' => 'u1', 'd' => '2025-09-01', 'dur' => 45, 'kcal' => 360, 'tipo' => 'A']);
        \App\Models\WorkoutHistory::create(['user_id' => 'u1', 'd' => '2025-09-03', 'dur' => 52, 'kcal' => 420, 'tipo' => 'B']);
        \App\Models\WorkoutHistory::create(['user_id' => 'u1', 'd' => '2025-09-05', 'dur' => 38, 'kcal' => 300, 'tipo' => 'C']);
        \App\Models\WorkoutHistory::create(['user_id' => 'u1', 'd' => '2025-09-08', 'dur' => 60, 'kcal' => 500, 'tipo' => 'A']);
        \App\Models\WorkoutHistory::create(['user_id' => 'u1', 'd' => '2025-09-10', 'dur' => 48, 'kcal' => 380, 'tipo' => 'B']);
        \App\Models\WorkoutHistory::create(['user_id' => 'u1', 'd' => '2025-09-12', 'dur' => 55, 'kcal' => 440, 'tipo' => 'C']);
        \App\Models\WorkoutHistory::create(['user_id' => 'u1', 'd' => '2025-09-14', 'dur' => 42, 'kcal' => 330, 'tipo' => 'A']);
    }
}
