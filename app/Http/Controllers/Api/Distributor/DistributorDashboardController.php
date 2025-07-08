<?php

namespace App\Http\Controllers\Api\Distributor;

use App\Http\Controllers\Controller;
use App\Models\DistributorOrder;
use App\Models\Order;
use App\Models\User;
use Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Session;

class DistributorDashboardController extends Controller
{
    public function __construct()
    {

        // $authenticatedUser = Auth::user();
        // dd(  $authenticatedUser);


    }

    public function getOrderCounts($id): JsonResponse
    {
        session()->put('random', '12345');

        $pending = DistributorOrder::where('distributor_id', $id)->where('status', 'pending')->count();
        $processing = DistributorOrder::where('distributor_id', $id)->where('status', 'processing')->count();
        $confirmed = DistributorOrder::where('distributor_id', $id)->where('status', 'confirmed')->count();
        $rejected = DistributorOrder::where('distributor_id', $id)->where('status', 'rejected')->count();

        return response()->json([
            'pending' => $pending,
            'processing' => $processing,
            'confirmed' => $confirmed,
            'rejected' => $rejected,
        ]);
    }
    public function getAgentCount($distributorId): JsonResponse
    {
        // Find the distributor
        $distributor = User::find($distributorId);

        // Check if the distributor exists
        if (!$distributor) {
            return response()->json([
                'agent_count' => 0
            ], 404);
        }

        // Count the agents if the distributor exists
        $agentCount = $distributor->agents()->count();

        return response()->json([
            'agent_count' => $agentCount
        ]);
    }


    public function getCommission(
        $distributorId
    ): JsonResponse {

        $commission = distriCommission($distributorId);

        return response()->json(['commission' => $commission]);
    }
}
