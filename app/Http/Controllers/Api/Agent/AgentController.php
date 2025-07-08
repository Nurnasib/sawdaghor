<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\AgentOrder;
use App\Models\Orderdetails;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    //
    public function getOrderCounts($id)
    {



        $pendingCount = AgentOrder::where('agent_id', $id)->where('status', 'pending')->count();
        $processingCount = Agentorder::where('agent_id', $id)->where('status', 'processing')->count();
        $confirmedCount = Agentorder::where('agent_id', $id)->where('status', 'confirmed')->count();
        $rejectedCount = Agentorder::where('agent_id', $id)->where('status', 'rejected')->count();

        return response()->json([
            'pending' => $pendingCount,
            'processing' => $processingCount,
            'confirmed' => $confirmedCount,
            'rejected' => $rejectedCount,
        ]);
    }

    public function profile($id)
    {
        $data = User::find($id);

        if (!$data) {
            return response()->json(['error' => 'User not found'], 404);
        }

        return response()->json([
            'data' => $data,
            'district_name' => $data->district->name ?? '',
            'zila_name' => $data->zila->name ?? '',
            'thana_name' => $data->thana->name ?? '',
        ]);
    }
    public function store(Request $request, $id)
    {
        try {
            // Validate the request
            $validated = $request->validate([
                "product_name.*" => 'required|string',
                "product_unit.*" => 'required|string',
                "product_color.*" => 'required|string',
                "product_quantity.*" => 'required|integer|min:1',
            ]);

            $orderNumber = "ORDER" . rand(10000, 99999);
            $orderDate = Carbon::now()->format('Y-m-d');

            $order = new AgentOrder();
            $order->order_number = $orderNumber;
            $order->order_note = $request->note;
            $order->order_date = $orderDate;
            $order->agent_id = $id;

            if ($request->hasFile('attachments') && is_array($request->file('attachments'))) {
                $uploadedFiles = $request->file('attachments');
                $filePaths = [];

                foreach ($uploadedFiles as $file) {
                    if ($file->isValid()) {
                        $fileName = 'attachment_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $filePath = '/uploads/attachments/' . $fileName;
                        $file->move(public_path('/uploads/attachments/'), $fileName);
                        $filePaths[] = $filePath;
                    }
                }

                $order->attachments = json_encode($filePaths);
            }

            $order->save();

            $orderDetailsArray = [];

            if ($request->has('product_name') && is_array($request->product_name)) {
                foreach ($request->product_name as $key => $item) {
                    $orderDetails = new Orderdetails();
                    $orderDetails->product_name = $item ?? null;
                    $orderDetails->order_id = $order->id;
                    $orderDetails->products_id = $request->product_id[$key] ?? null;
                    $orderDetails->product_category = $request->product_category[$key] ?? null;
                    $orderDetails->product_size = $request->product_size[$key] ?? null;
                    $orderDetails->product_color = $request->product_color[$key] ?? null;
                    $orderDetails->product_unit = $request->product_unit[$key] ?? null;

                    if ($request->hasFile('product_thumbnail') && isset($request->file('product_thumbnail')[$key]) && $request->file('product_thumbnail')[$key]->isValid()) {
                        $thumbnail = $request->file('product_thumbnail')[$key];
                        $thumbnailName = 'thumbnail_' . time() . '.' . $thumbnail->getClientOriginalExtension();
                        $thumbnail->move(public_path('uploads/orders'), $thumbnailName);
                        $orderDetails->product_thumbnail = $thumbnailName;
                    } else {
                        $orderDetails->product_thumbnail = null;
                    }

                    if ($request->product_id[$key] == 0) {
                        $orderDetails->product_type = "custom";
                    }

                    $orderDetails->product_quantity = $request->product_quantity[$key] ?? null;
                    $orderDetails->save();

                    // Add orderDetails to the array
                    $orderDetailsArray[] = $orderDetails;
                }
            }

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'order' => $order,
                'order_details' => $orderDetailsArray,
            ], 201);
        } catch (\Exception $e) {
            // Return error response
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while placing the order.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function ordershow($id, $id2)
    {
        $order = Agentorder::where('agent_id', $id)
            ->where('id', $id2)
            ->with(['orderdetails'])
            ->first();

        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        $orderDetailsArray = [];

        foreach ($order->orderdetails as $detail) {
            $orderDetailsArray[] = [
                'product_name' => $detail->product_name,
                'unit' => $detail->product_unit,
                'order_date' => $order->order_date,
                'quantity' => $detail->product_quantity,
                'price' => $detail->price,
            ];
        }


        $info = [
            'order_number' => $order->order_number,
            'status' => ucfirst($order->status),
            'total_quantity' => $order->orderdetails->sum('product_quantity'),
            'order_date' => $order->order_date,
            'order_details' => $orderDetailsArray,
            'attachments' => is_array($order->attachments) ? $order->attachments : json_decode($order->attachments, true),

        ];

        return response()->json($info);
    }
    public function orderlist($id)
    {
        $orders = Agentorder::where('agent_id', $id)->get();


        $data = [];

        foreach ($orders as $order) {
            $data[] = [
                'id' => $order->id,
                'agent_name' => $order->user->name ?? null,
                'order_number' => $order->order_number,
                 'status' => ucfirst($order->status),
                'order_date' => $order->created_at->format('Y-m-d H:i:s'),
                'attachments' => $order->attachments,
                'assign_by' => $order->distribute->name ?? 'Not Assign yat' ,
                'total_quantity' => $order->orderdetails->sum('product_quantity'),
            ];
        }

        return response()->json($data);
    }

    public function invoice($id)
    {
        $distributorOrders = Orderdetails::where('order_id', $id)->get();

        $orderDetailsArray = [];
        $totalQuantity = 0;
        $totalPrice = 0;

        foreach ($distributorOrders as $detail) {
            $orderDetailsArray[] = [
                'product_name' => $detail->product_name,
                'unit'         => $detail->product_unit,
                'quantity'     => $detail->product_quantity,
                'price'        => $detail->price,
            ];

            $totalQuantity += $detail->product_quantity;
            $totalPrice += $detail->price;
        }

        $firstOrder = $distributorOrders->first();
        $orderInfo = [
            'order_date'   => $firstOrder?->distributorprder?->order_date ?? null,
            'order_number' => $firstOrder?->distributorprder?->order_number ?? null,
        ];

        // Return response
        return response()->json([
            'order_details'  => $orderDetailsArray,
            'total_quantity' => $totalQuantity,
            'total_price'    => $totalPrice,
            'order_info'     => $orderInfo,
        ]);
    }

    public function processing($id)
    {
        $distributorOrders = AgentOrder::where('agent_id', $id)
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

}
