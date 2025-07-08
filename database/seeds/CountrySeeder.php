<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $response = Http::get('https://sohojapi.vercel.app/api/divisions');

        foreach ($response->json() as $division) {
            Country::create([
                'id' => $division['id'],
                'code' => $division['id'],
                'name' => $division['name'],
                'zone_id' => null,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
