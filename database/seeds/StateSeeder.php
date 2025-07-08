<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\District;
use App\Models\State;

class StateSeeder extends Seeder
{
    public function run()
    {
        $state_data = Http::get('https://sohojapi.vercel.app/api/districts');

        foreach ($state_data->json() as $district) {
            State::create([
                'id' => $district['id'],
                'name' => $district['name'],
                'country_id' => $district['country_id'],
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
