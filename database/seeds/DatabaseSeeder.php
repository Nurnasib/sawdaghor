<?php

use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\Zone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Country::truncate();
        State::truncate();
        City::truncate();
        Zone::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Division/country 
        $response = Http::get('https://sohojapi.vercel.app/api/divisions');
        foreach ($response->json() as $division) {
            // dd($division);
            Country::create([
                'id' => $division['id'],
                'code' => $division['id'],
                'name' => $division['name'],
                'zone_id' => "",
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        //state
        $state_data = Http::get('https://sohojapi.vercel.app/api/districts');

        foreach ($state_data->json() as $district) {
            // dd($district);
            State::create([
                'id' => $district['id'],
                'name' => $district['name'],
                'country_id' => $district['division_id'],
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        //city/upazila
        $districts = State::all();
        foreach ($districts as $district) {
            $url = "https://sohojapi.vercel.app/api/upzilas/{$district->id}";
            $city = Http::get($url);
            foreach ($city->json() as $upazila) {
                // dd($upazila);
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
        }

        // Union/zone
        $cities = City::all();
        foreach ($cities as $upazila) {
            $url = "https://sohojapi.vercel.app/api/unions/{$upazila->id}";
            $unions = Http::get($url);
            foreach ($unions->json() as $union) {
// dd($union);
                Zone::create([
                    'id' => $union['id'],
                    'name' => $union['name'],
                    'upozilla_id' => $union['upzila_id'],
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
