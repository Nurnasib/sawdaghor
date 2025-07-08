<?php

namespace App\Http\Controllers\Api\Distributor;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Thana;
use App\Models\Zila;

class LocationController extends Controller
{
    public function getDistricts()
    {
        // Get all districts
        $locations = District::all();
        $loc = [];

        foreach ($locations as $location) {
            $loc[] = [
                'id' => $location->id,
                'name' => $location->name,
            ];
        }

        return response()->json($loc);
    }

    public function getZilasByDistrict($districtId)
    {
        // Get zilas based on district ID
        $zilas = Zila::where('districts_id', $districtId)->get();
        $loc = [];

        // Loop through each zila and store its data in the array
        foreach ($zilas as $zila) {
            $loc[] = [
                'id' => $zila->id,
                'name' => $zila->name,
            ];
        }

        // Return zilas as JSON
        return response()->json($loc);
    }

    public function getThanasByZila($zilaId)
    {
        // Get thanas based on zila ID
        $thanas = Thana::where('zila_id', $zilaId)->get();
        $loc = [];

        // Loop through each thana and store its data in the array
        foreach ($thanas as $thana) {
            $loc[] = [
                'id' => $thana->id,
                'name' => $thana->name,
            ];
        }

        // Return thanas as JSON
        return response()->json($loc);
    }
}
