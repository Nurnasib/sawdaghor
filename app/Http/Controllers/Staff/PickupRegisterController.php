<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PickupRegistration;
use App\Models\PickupRegistrationDetails;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
class PickupRegisterController extends Controller
{

    public function index()
    {
        $pickups = PickupRegistration::orderBy('id','desc')->where('staff_id',auth()->user()->id)->get();
        return view('backend.stafforder.pickup_show', compact('pickups'));
    }

    public function create(Request $request)
    {
        $categories = Category::all();
        $categoryId = $request->input('category_id');

        $productsQuery = Product::query();

        if ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }

        $products = $productsQuery->paginate(12);

        return view('backend.stafforder.register', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $today = Carbon::now()->format('Y-m-d');

        $existingOrder = PickupRegistration::whereDate('date', $today)
            ->where('staff_id', auth()->user()->id)
            ->first();

        if ($existingOrder) {
            flash(translate('A return has already been made today.'))->success();
            return redirect()->back();
        }

        $orderDate = Carbon::now()->format('Y-m-d');
        $order = new PickupRegistration();
        $order->note = $request->note;
        $order->date = $orderDate;
        $order->staff_id = auth()->user()->id;
        $order->pickup_id = $request->pickup_id;

        $order->save();

        if ($request->has('product_name') && is_array($request->product_name)) {
            foreach ($request->product_name as $key => $item) {
                $orderDetails = new PickupRegistrationDetails();
                $orderDetails->registration_id = $order->id;
                $orderDetails->product_name = $item ?? null;
                $orderDetails->product_price = $request->price[$key];
                $orderDetails->product_id = $request->product_id[$key];
                $orderDetails->product_quantity = $request->quantity[$key];

                $orderDetails->save();
            }
        }

        flash(translate('Order placed successfully'))->success();

        return redirect()->back()->with('success', 'Order placed successfully!');
    }

    public function returnquanity($id, Request $request){

        $orders = PickupRegistrationDetails::where('registration_id',$id)->get();

        return view('backend.stafforder.return_quanity',compact('orders'));


    }

    public function returnquanityupdate($id, Request $request){

        $orders = PickupRegistrationDetails::find($id);

        if ($request->has('return_quantity') && is_array($request->return_quantity)) {

            foreach ($request->return_quantity as $key => $item) {

                $orders->return_quantity = $item;

                $orders->save();

            }

        }

        flash(translate('Order Return updated successfully'))->success();

        return redirect()->back()->with('success', 'Order Updated successfully!');


    }
}
