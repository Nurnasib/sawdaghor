<?php

namespace App\Http\Controllers;

use App\Models\EasyOrder;
use Illuminate\Http\Request;

class EasyOrderController extends Controller
{
    public function store(Request $request){

        $easyorder = new EasyOrder();

        $easyorder->name = $request->name;
        $easyorder->email = $request->email;
        $easyorder->phone = $request->phone;
        $easyorder->message = $request->message;

        $easyorder->save();

        flash(translate('Easy Order Completed Our Team Will Contact You as soon as Posibile'))->success();

        return redirect()->route('home');


    }

    public function index(){

        $orders = EasyOrder::all();

        return view('frontend.easy_order.index',compact('orders'));

    }
    public function status($id, Request $request)
{
    $order = EasyOrder::find($id);

    // Update the status based on the request
    $order->status = $request->input('status');
    $order->save();

    // Prepare a success message based on the new status
    $message = translate('Order status updated to: ') . ucwords($order->status);

    return response()->json(['message' => $message], 200);
}

}
