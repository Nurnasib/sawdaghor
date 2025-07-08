<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\City;


class CitySeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        City::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $districts = City::all(); // District table থেকে সব district_id আনছে

        foreach ($districts as $district) {
            $url = "https://sohojapi.vercel.app/api/upzilas/{$district->id}";

            $response = Http::get($url);

            if ($response->successful()) {
                foreach ($response->json() as $upazila) {
                    City::create([
                        'id' => $upazila['id'],
                        'name' => $upazila['name'],
                        'state_id' => $upazila['district_id'],
                        'cost' => 0,
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                echo "✅ Upazilas inserted for District ID: {$district->id}\n";
            } else {
                echo "❌ Failed to load upazilas for District ID: {$district->id}\n";
            }
        }
    }
}
