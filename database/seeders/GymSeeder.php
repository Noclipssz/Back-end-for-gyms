<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GymSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Gym::create(['id' => 'g1', 'nome' => 'Academia Centro', 'local' => 'centro']);
        \App\Models\Gym::create(['id' => 'g2', 'nome' => 'Iron House', 'local' => 'centro']);
        \App\Models\Gym::create(['id' => 'g3', 'nome' => 'Athletic Club', 'local' => 'centro']);
    }
}
