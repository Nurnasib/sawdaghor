<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pickup;
use App\Models\PickupRegistration;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function getPickups(): JsonResponse
    {
        $loc = [];

        $pickups = Pickup::all();

        foreach ($pickups as $pickup) {
            $loc[] = [
                'id' => $pickup->id,
                'thumbnail_image' => static_asset($pickup->thumbnail_image),  // Full URL for the image
                'Adress' => $pickup->pickup_address ?? 'N/A',  // Using pickup_address for name
            ];
        }

        return response()->json($loc);  // Return the JSON response
    }


    public function show_pickupsection($id): JsonResponse
    {
        $data = Pickup::find($id);

        if (!$data) {
            return response()->json(['message' => 'Pickup not found'], 404);
        }

        $currentDate = Carbon::now()->format('Y-m-d');

        // Fetch the registration data along with the related pickup registration
        $registerdata = PickupRegistration::with('pickupregistartion')
            ->where('pickup_id', $data->id)
            ->where('date', $currentDate)
            ->first();

        // Initialize response array
        $response = [
            'pickup_address' => $data->pickup_address,
            'manager_name' => $data->manager_name, // Fix typo 'mannager_name'
            'driver_name' => $data->driver_name,
            'driver_number' => $data->driver_number,
            'latitude' => $data->latitude,
            'longitude' => $data->longitude,
            'products' => [], // Initialize products array
        ];

        // Check if registerdata exists and has pickupregistartion
        if ($registerdata && $registerdata->pickupregistartion) {
            foreach ($registerdata->pickupregistartion as $product) {
                $response['products'][] = [
                    'product_name' => $product->product_name,
                    'product_price' => $product->product_price,
                ];
            }
        }

        return response()->json($response);
    }

}
