<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FitpanelUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\FitpanelUser::create(['id' => 'u1', 'gym_id' => 'g1', 'nome' => 'Bruna']);
        \App\Models\FitpanelUser::create(['id' => 'u2', 'gym_id' => 'g1', 'nome' => 'Diego']);
        \App\Models\FitpanelUser::create(['id' => 'u3', 'gym_id' => 'g1', 'nome' => 'Letícia']);
        \App\Models\FitpanelUser::create(['id' => 'u4', 'gym_id' => 'g2', 'nome' => 'Rafael']);
        \App\Models\FitpanelUser::create(['id' => 'u5', 'gym_id' => 'g2', 'nome' => 'Camila']);
        \App\Models\FitpanelUser::create(['id' => 'u6', 'gym_id' => 'g3', 'nome' => 'João']);
        \App\Models\FitpanelUser::create(['id' => 'u7', 'gym_id' => 'g3', 'nome' => 'Mariana']);
        \App\Models\FitpanelUser::create(['id' => 'u8', 'gym_id' => 'g3', 'nome' => 'Paulo']);
    }
}
