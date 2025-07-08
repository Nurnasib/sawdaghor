<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageDetails;
use Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GiftsCardController extends Controller
{
    public function gift(): JsonResponse
    {
        $loc = [];

        $pickups = Package::all();

        foreach ($pickups as $pickup) {
            $loc[] = [
                'id' => $pickup->id,
                'image' => static_asset($pickup->package_image),  // Full URL for the image
            ];
        }

        return response()->json($loc);
    }



    public function storePackageDetail(Request $request)
    {
        // Step 1: Validation rules
        // $validated = $request->validate([
        //     'package_id' => 'required|exists:packages,id',
        //     'active_date' => 'required|date',
        //     'amount' => 'required|numeric',
        //     'discount' => 'nullable|numeric',
        //     'method' => 'required|string',
        //     'expiry_date' => 'required|date|after_or_equal:active_date',
        //     'payment_status' => 'nullable|in:paid,not_paid',
        //     'status' => 'nullable|in:active,not_active',
        // ]);

        $check = PackageDetails::where("customer_id", Auth::id())
            ->where("package_id", $request->package_id)
            ->where("status", "not_active")
            ->first();

        if ($check) {
            return response()->json([
                'message' => translate('You already Request One, Please wait for approve')
            ], 400);
        }

        try {
            $packageDetail = new PackageDetails();
            $packageDetail->customer_id = $request->customer_id;
            $packageDetail->active_date = $request->active_date;
            $packageDetail->package_id = $request->package_id;
            $packageDetail->amount = $request->package_amount;
            $packageDetail->discount = $request->discount;
            $packageDetail->expiry_date = $request->expiry_date;
            $packageDetail->method = $request->method;
            $packageDetail->payment_status = $request->payment_status ?? 'not_paid';
            $packageDetail->status = $request->status ?? 'not_active';
            $packageDetail->save();

            return response()->json([
                'message' => translate('Package Request successful'),
                'data' => $packageDetail
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Error storing package details: ' . $e->getMessage());

            return response()->json([
                'message' => translate('An error occurred. Please try again later.'),
                'error' => $e->getMessage(),
                'trace' => $e->getTrace() 
            ], 500);
        }
    }


    public function giftdetails($id): JsonResponse
    {
        $pickup = Package::find($id);

        if (!$pickup) {
            return response()->json(['message' => 'Package not found'], 404);
        }

        $loc = [
            'id' => $pickup->id,
            'image' => static_asset($pickup->package_image),
            'amount' => $pickup->package_amount,
            'validity' => $pickup->package_price,
            'discount' => $pickup->discount,
        ];

        return response()->json($loc);
    }



}
