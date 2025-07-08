<?php

namespace App\Http\Controllers\Api\Distributor;

use App\Http\Controllers\Controller;
use App\Models\AgentOrder;
use App\Models\Category;
use App\Models\DistributerCommission;
use App\Models\DistributorOrder;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DistributorProductController extends Controller
{
    public function categories()
    {
        $categories = Category::all();
        $info = []; // Ensure $info is initialized

        foreach ($categories as $category) {
            $info[] = [
                'id' => $category->id,
                'name' => $category->name
            ];
        }

        return response()->json($info);
    }
public function products($id = null)
{
    if ($id) {
        $products = Product::where('category_id', $id)->get();
    } else {
        $products = Product::all();
    }

    $simplifiedProducts = [];

    foreach ($products as $product) {
        $simplifiedProducts[] = [
            'id' => $product->id,
            'name' => $product->name,
            'image' => $product->photos ? uploaded_asset($product->photos) : 'https://via.placeholder.com/150x150',
            'barcode' => $product->barcode,
            'price' => $product->unit_price,
            'tax' => $product->taxes->sum('tax'),
        ];
    }

    return response()->json($simplifiedProducts);
}




    public function processing($id)
    {
        $distributorOrders = DistributorOrder::where('distributor_id', $id)
            ->where('status', 'Processing')
            ->with('orderdetails')
            ->get();

        $info = [];
        foreach ($distributorOrders as $distributorOrder) {
            foreach ($distributorOrder->orderdetails as $orderDetail) {
                $info[] = [
                    'product_name' => $orderDetail->product_name ?? null,
                    'quantity' => $orderDetail->product_quantity ?? null,
                    'asking_price' => $orderDetail->price ?? null,
                    'unit' => $orderDetail->product_unit ?? null,
                    'status' => $distributorOrder->status ?? null,
                ];
            }
        }

        return response()->json($info);
    }
    public function getOrders($userId)
{
    try {
        $agentIds = User::where('distributor_id', $userId)->pluck('id');

        $orders = AgentOrder::where('assign_id', $userId)
            ->orWhereIn('agent_id', $agentIds)
            ->get();

        $response = $orders->map(function ($order) {
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'name' => $order->user->name ?? 'N/A',
                'order_date' => $order->order_date,
                'order_quantity' => $order->orderdetails->sum('product_quantity') ?? 0,
                'status' => $order->status,
                'assigned_by' => $order->distribute->name ?? 'Not Assigned Yet', 
                'commission' => DistributerCommission::where('table_id', $order->id)->value('amount') ?? 0,
            ];
        });

        // Return the JSON response
        return response()->json([
            'success' => true,
            'data' => $response,
        ]);
    } catch (\Exception $e) {
        // Handle any errors
        return response()->json([
            'success' => false,
            'message' => 'An error occurred: ' . $e->getMessage(),
        ], 500);
    }
}


    public function getAgentsByDistributorId($id)
    {
        try {
            $agents = User::where('distributor_id', $id)->get();

            if ($agents->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No agents found for the specified distributor.',
                ], 404);
            }

            $info = []; // Initialize the array to hold agent details

            foreach ($agents as $agent) {
                $orders = AgentOrder::with('orderdetails')
                    ->where('agent_id', $agent->id)
                    ->get();

                $totalCommission = $orders->sum(function ($order) {
                    return $order->orderdetails->sum('price');
                });

                $info[] = [
                    'name' => $agent->name ?? null,
                    'email' => $agent->email ?? null,
                    'phone' => $agent->phone ?? null,
                    'total_commission' => $totalCommission,
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $info,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }
}
