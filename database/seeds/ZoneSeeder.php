<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Zone;
use App\Models\City;

class ZoneSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Zone::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $cities = City::all();

        foreach ($cities as $city) {
            $url = "https://sohojapi.vercel.app/api/unions/{$city->id}";
            $response = Http::get($url);

            if ($response->successful()) {
                foreach ($response->json() as $union) {
                    Zone::create([
                        'id' => $union['id'],
                        'name' => $union['name'],
                        'city_id' => $union['upazila_id'],
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                echo "✅ Inserted unions for city ID: {$city->id}\n";
            } else {
                echo "❌ Failed for city ID: {$city->id}\n";
            }
        }
    }
}
