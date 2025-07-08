<?php

namespace App\Http\Controllers\Api\Distributor;

use App\Http\Controllers\Controller;
use App\Models\CommissionPayment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaidHistoryController extends Controller
{
    public function paidhistory($id)
    {

        $payments = CommissionPayment::where('user_id', $id)->get();



        return response()->json($payments);
    }

    public function profile($id)
    {
        // Find the user by ID
        $data = User::find($id);

        if (!$data) {
            return response()->json(['error' => 'User not found'], 404);
        }

        return response()->json([
            'data' => $data,
            'distributor_type' => $data->distributor_type == 'Distributor' ? 'General Distributor' : 'Super Distributor',
            'district_name' => $data->district->name ?? '',
            'zila_name' => $data->zila->name ?? '',
            'thana_name' => $data->thana->name ?? '',
        ]);
    }



    public function filterPayments(Request $request, $id)
    {
        // Validate the date range input
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        try {
            $startDate = Carbon::parse($validated['start_date'])->startOfDay();
            $endDate = Carbon::parse($validated['end_date'])->endOfDay();

            $payments = CommissionPayment::where('user_id', $id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();

            return response()->json(
                $payments,
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }
}
