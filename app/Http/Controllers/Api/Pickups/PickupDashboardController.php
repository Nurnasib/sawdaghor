<?php

namespace App\Http\Controllers\Api\Pickups;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Pickup;
use App\Models\PickupRegistration;
use App\Models\PickupRegistrationDetails;
use App\Models\Staff;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator;

class PickupDashboardController extends Controller
{
    public function dashbaord($id)
    {
        $pickup = Staff::where('user_id', $id)->first();
        $p['pickup_id'] =  $pickup->pickup_id ?? null;
        $p['staff_id'] =  $pickup->user_id ?? null;
        $p['pickup_name'] =  $pickup->pickups->pickup_name ?? null;
        $p['pickup_number'] =  $pickup->pickups->pickup_number ?? null;
        return response()->json($p);
    }
    public function pickups($id)
    {
        $pickups = PickupRegistration::orderBy('id', 'desc')
            ->where('staff_id', $id)
            ->get();

        $pickupData = [];

        foreach ($pickups as $pickup) {
            $pickupData[] = [
                'id' => $pickup->id ?? null,
                'note' => $pickup->note ?? null,
                'date' => $pickup->date ?? null,
                'quantity' => $pickup->pickupregistartion->count() ?? null,  // Ensure 'pickupregistartion' is a valid relationship
            ];
        }

        return response()->json($pickupData);
    }
    public function returnquanity($id, Request $request)
    {
        $orders = PickupRegistrationDetails::with('product')
            ->where('registration_id', $id)
            ->get();

        if ($orders->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No orders found for this registration ID.',
            ], 404);
        }

        $orderData = [];

        foreach ($orders as $order) {
            $orderData[] = [
                'id' => $order->id,
                'product_name' => $order->product ? $order->product->name : 'Unknown',
                'product_price' => $order->product_price,
                'product_quantity' => $order->product_quantity,
                'return_quantity' => $order->return_quantity,
            ];
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Orders fetched successfully.',
            'data' => $orderData,
        ], 200);
    }




    public function location(Request $request, $id)
    {
        // Validation
    $validator = Validator::make($request->all(), [
        'latitude' => 'required',
        'longitude' => 'required',
    ]);

    // Handle Validation Errors
    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed.',
            'errors' => $validator->errors(),
        ], 422);
    }

    try {
        $pickup = Pickup::find($id);

        if (!$pickup) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pickup not found.',
            ], 404);
        }

        // Update the pickup record
        $pickup->latitude = $request->latitude;
        $pickup->longitude = $request->longitude;
        $pickup->pickup_address = $request->pickup_address;
        $pickup->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Address stored successfully.',
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong.',
            'error' => $e->getMessage(), // Optionally include the exception message for debugging
        ], 500);
    }
    }

    public function returnQuantityUpdate($id, Request $request)
    {
        $order = PickupRegistrationDetails::find($id);

        if (!$order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Order not found.',
            ], 404);
        }

        if ($request->has('return_quantity') && is_numeric($request->return_quantity)) {
            $order->return_quantity = $request->return_quantity;
            $order->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Order return updated successfully!',
                'order_id' => $order->id,
                'return_quantity' => $order->return_quantity,
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Return quantity not provided or invalid.',
        ], 400);
    }



    public function store(Request $request, $pickupid, $staffId)
    {
        $validator = Validator::make($request->all(), [
            // 'staff_id' => 'required|integer',
            'note' => 'nullable|string',
            // 'pickup_id' => 'required|integer',
            'product_name' => 'nullable|array',
            'product_name.*' => 'nullable|string',
            'price' => 'nullable|array',
            'price.*' => 'nullable|numeric',
            'product_id' => 'nullable|array',
            'product_id.*' => 'nullable|integer',
            'quantity' => 'nullable|array',
            'quantity.*' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 400);
        }

        $today = Carbon::now()->format('Y-m-d');

        $existingOrder = PickupRegistration::whereDate('date', $today)
            ->where('staff_id', $staffId)
            ->first();

        if ($existingOrder) {
            return response()->json([
                'status' => 'error',
                'message' => 'A Register has already been made today.',
            ], 400);
        }

        $orderDate = Carbon::now()->format('Y-m-d');
        $order = new PickupRegistration();
        $order->note = $request->note;
        $order->date = $orderDate;
        $order->staff_id = $staffId;
        $order->pickup_id = $pickupid;
        $order->save();

        if ($request->has('product_name') && is_array($request->product_name)) {
            foreach ($request->product_name as $key => $item) {
                $orderDetails = new PickupRegistrationDetails();
                $orderDetails->registration_id = $order->id;
                $orderDetails->product_name = $item ?? null;
                $orderDetails->product_price = $request->price[$key] ?? null;
                $orderDetails->product_id = $request->product_id[$key] ?? null;
                $orderDetails->product_quantity = $request->quantity[$key] ?? null;

                $orderDetails->save();
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Order placed successfully!',
            'order_id' => $order->id,
        ], 200);
    }

    public function userall()
    {
        $users = User::all();

        foreach ($users as $user) {
            $use[] = [
                'id' => $user->id,
                'name' => $user->name,
            ];
        };
        return response()->json($use);
    }

    public function posstore(Request $request, $id)
    {
        $payment = new Order();
        $payment->user_id = $id;
        $payment->payment_type = 'offline_payment';
        $payment->pickup_id = request('pickup_id');
        $payment->tracking_code = request('offline_trx_id');
        $payment->grand_total = request('grand_total');
        $payment->code = date('Ymd-His').rand(10,99);

        $payment->save();

        if ($request->has('product_id')) {

            foreach($request->product_id as $key => $item){
                $OrderDetail = new OrderDetail();
                $OrderDetail->product_id = $item;
                $OrderDetail->order_id = $payment->id;
                $OrderDetail->quantity = $request->quantity[$key];
                $OrderDetail->save();
            }

        }

        return response()->json([
            'status' => 'success',
            'message' => 'Order processed successfully',
            'order id' => $payment->id
        ], 201);
    }

    public function invoice($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'error' => 'Order not found'
            ], 404);
        }

        $total_price = 0;
        $total_product_tax = 0;

        $orderDetails = $order->orderDetails->map(function ($product_sale_data) use (&$total_price, &$total_product_tax) {
            $totalprice = $product_sale_data->price * $product_sale_data->quantity;

            $total_product_tax += $product_sale_data->tax;
            $total_price += $totalprice;

            return [
                'product_name' => $product_sale_data->product->name ?? '',
                'quantity' => $product_sale_data->quantity,
                'price' => number_format((float) $product_sale_data->product->unit_price, 2, '.', ','),
                'tax' => number_format((float) $product_sale_data->tax, 2, '.', ',')
            ];
        });

        return response()->json([
                'order_details' => $orderDetails,
                'order code' => $order->code,
        ], 200);
    }
}
