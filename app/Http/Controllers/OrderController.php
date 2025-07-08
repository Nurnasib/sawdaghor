<?php

namespace App\Http\Controllers;

use App\Http\Controllers\AffiliateController;
use App\Models\AffiliateUser;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Address;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\OrderDetail;
use App\Models\CouponUsage;
use App\Models\Coupon;
use App\Models\User;
use App\Models\CombinedOrder;
use App\Models\SmsTemplate;
use Auth;
use Mail;
use App\Mail\InvoiceEmailManager;
use App\Models\AffiliateLog;
use App\Models\Branch;
use App\Models\Shop;
use App\Models\DeliveryHistory;
use App\Models\DeliveryBoy;
use App\Utility\NotificationUtility;
use CoreComponentRepository;
use App\Utility\SmsUtility;
use Illuminate\Support\Facades\Route;

class OrderController extends Controller
{

    public function __construct()
    {
        // Staff Permission Check
        $this->middleware(['permission:view_all_orders|view_inhouse_orders|view_seller_orders|view_pickup_point_orders'])->only('all_orders');
        $this->middleware(['permission:view_order_details'])->only('show');
        $this->middleware(['permission:delete_order'])->only('destroy');
    }

    // All Orders
    public function all_orders(Request $request)
    {
        CoreComponentRepository::instantiateShopRepository();

        $date = $request->date;
        $sort_search = null;
        $delivery_status = null;
        $payment_status = '';

        $orders = Order::orderBy('id', 'desc');
        $admin_user_id = User::where('user_type', 'admin')->first()->id;

        if(auth()->user()->user_type == 'branch'){
            $orders = $orders->where('branch_id',auth()->user()->branch->id);
            $admin_user_id = auth()->user()->id;
        }

        if (
            Route::currentRouteName() == 'inhouse_orders.index' &&
            Auth::user()->can('view_inhouse_orders')
        ) {
            $orders = $orders->where('orders.seller_id', '=', $admin_user_id);
        } else if (
            Route::currentRouteName() == 'seller_orders.index' &&
            Auth::user()->can('view_seller_orders')
        ) {
            $orders = $orders->where('orders.seller_id', '!=', $admin_user_id);
        } else if (
            Route::currentRouteName() == 'pick_up_point.index' &&
            Auth::user()->can('view_pickup_point_orders')
        ) {
            $orders->where('shipping_type', 'pickup_point')->orderBy('code', 'desc');
            if (
                Auth::user()->user_type == 'staff' &&
                Auth::user()->staff->pick_up_point != null
            ) {
                $orders->where('shipping_type', 'pickup_point')
                    ->where('pickup_point_id', Auth::user()->staff->pick_up_point->id);
            }
        } else if (
            Route::currentRouteName() == 'all_orders.index' &&
            Auth::user()->can('view_all_orders')
        ) {
        } else {
            abort(403);
        }

        if ($request->search) {
            $sort_search = $request->search;
            $orders = $orders->where('code', 'like', '%' . $sort_search . '%');
        }
        if ($request->payment_status != null) {
            $orders = $orders->where('payment_status', $request->payment_status);
            $payment_status = $request->payment_status;
        }
        if ($request->delivery_status != null) {
            $orders = $orders->where('delivery_status', $request->delivery_status);
            $delivery_status = $request->delivery_status;
        }
        if ($date != null) {
            $orders = $orders->where('created_at', '>=', date('Y-m-d', strtotime(explode(" to ", $date)[0])) . '  00:00:00')
                ->where('created_at', '<=', date('Y-m-d', strtotime(explode(" to ", $date)[1])) . '  23:59:59');
        }
        $orders = $orders->paginate(50);
        return view('backend.sales.index', compact('orders', 'sort_search', 'payment_status', 'delivery_status', 'date'));
    }

    public function show($id)
    {
        $order = Order::findOrFail(decrypt($id));
        $order_shipping_address = json_decode($order->shipping_address);
        $delivery_boys = User::where('user_type', 'delivery_boy');
        if(auth()->user()->user_type == 'branch'){
            $delivery_boys = $delivery_boys->where('branch_id',auth()->user()->branch->id);
        }
        $delivery_boys = $delivery_boys->get();
        $order->viewed = 1;
        $order->save();

        $order_detail_query = OrderDetail::where('order_id', decrypt($id))->get()->groupBy('seller_id');

        $orderDetails = [];

        foreach ($order_detail_query as $index => $items) {

            $item = [];
            $total_price = 0;
            $total_profit = 0;
            foreach ($items as $key => $single) {
                $total_price += $single->price;
                $total_profit += $single->purchase_price;

                array_push($item,
                [
                    'id' => $single->id,
                    'product_id' => $single->product->id,
                    // 'product_name' => $single->product->name,
                    'product_name' => $single->product->getTranslation('name'),
                    'thumbnail_img' => $single->product->thumbnail_img,
                    'slug' => $single->product->slug,
                    'variation' => $single->variation,
                    'price' => single_price($single->price ??0),
                    'unit_price' => single_price($single->quantity ? $single->price/$single->quantity : 0),
                    'purchase_price' => single_price($single->quantity ? $single->purchase_price/$single->quantity: 0),
                    'tax' => single_price($single->tax),
                    'shipping_cost' => single_price($single->shipping_cost),
                    'coupon_discount' => single_price($single->coupon_discount),
                    'quantity' => (int)$single->quantity,
                    'unit' => $single->product->unit,
                    'weight' => strval($single->product->weight*$single->quantity),
                    'payment_status' => $single->payment_status,
                    'payment_status_string' => ucwords(str_replace('_', ' ', $single->payment_status)),
                    'delivery_status' => $single->delivery_status,
                    'delivery_status_string' => $single->delivery_status == 'pending' ? "Order Placed" : ucwords(str_replace('_', ' ', $single->delivery_status)),
                ]);
            }

            $shop = Shop::where('user_id',$index)->first();

            array_push($orderDetails,[
                'seller_id'=>$index,
                'shop_name'=>$shop->name ?? '',
                'total_price'=> format_price($total_price),
                'profit'=> format_price($total_profit),
                'items' => $item,
            ]);
        }

        return view('backend.sales.show', compact('order', 'delivery_boys', 'orderDetails'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $carts = Cart::where('user_id', Auth::user()->id)
            ->get();
        $branch = Branch::find(auth()->user()->branch_id);

        if ($carts->isEmpty()) {
            flash(translate('Your cart is empty'))->warning();
            return redirect()->route('home');
        }

        $user = User::find(auth()->user()->id);

        $address = Address::where('id', $carts[0]['address_id'])->first();

        $shippingAddress = [];
        if ($address != null) {
            $shippingAddress['name']        = Auth::user()->name;
            $shippingAddress['email']       = Auth::user()->email;
            $shippingAddress['address']     = $address->address;
            $shippingAddress['country']     = $address->country->name;
            $shippingAddress['state']       = $address->state->name;
            $shippingAddress['city']        = $address->city->name;
            $shippingAddress['postal_code'] = $address->postal_code;
            $shippingAddress['phone']       = $address->phone;
            if ($address->latitude || $address->longitude) {
                $shippingAddress['lat_lang'] = $address->latitude . ',' . $address->longitude;
            }
        }

        $combined_order = new CombinedOrder;
        $combined_order->user_id = Auth::user()->id;
        $combined_order->shipping_address = json_encode($shippingAddress);
        $combined_order->save();

        $order = new Order;
        $order->combined_order_id = $combined_order->id;
        $order->user_id = $user->id;
        $order->shipping_address = $combined_order->shipping_address;

        $order_code = date('Ymd-His') . rand(10, 99);
        $order->payment_type = $request->payment_option;
        $order->delivery_viewed = '0';
        $order->payment_status_viewed = '0';
        $order->code = $order_code;
        $order->date = strtotime('now');
        $order->payment_status = 'unpaid';


        $order->branch_id = $user->branch_id;
        $order->shipping_cost = $branch->delivery_fee;
        $shipping = $branch->delivery_fee;;

        $order->save();

        $subtotal = 0;
        $tax = 0;
        $coupon_discount = 0;
        $total_profit = 0;
        $total_cost = 0;


        $seller_products = array();
        foreach ($carts as $cartItem) {
            $product_ids = array();
            $product = Product::find($cartItem['product_id']);
            if (isset($seller_products[$product->user_id])) {
                $product_ids = $seller_products[$product->user_id];
            }
            array_push($product_ids, $cartItem);
            $seller_products[$product->user_id] = $product_ids;
        }

        foreach ($seller_products as $seller_product) {
            foreach ($seller_product as $key => $cartItem) {
                $product = Product::find($cartItem['product_id']);

                $subtotal += cart_product_price($cartItem, $product, false, false);
                $tax += cart_product_tax($cartItem, $product,false);
                $coupon_discount += $cartItem['discount'];


                $order_detail = new OrderDetail;
                $order_detail->user_id = $user->id;
                $order_detail->order_id = $order->id;
                $order_detail->seller_id = $product->user_id;
                $order_detail->product_id = $product->id;
                $order_detail->combined_order_id = $combined_order->id;
                $order_detail->code = $order_code;
                $order_detail->price = cart_product_price($cartItem, $product, false, false);
                $order_detail->tax = cart_product_tax($cartItem, $product,false) * $cartItem['quantity'];
                $order_detail->shipping_type = $cartItem['shipping_type'];
                $order_detail->product_referral_code = $cartItem['product_referral_code'];

                // start order profit
                $product_profit = ($product->unit_price-$product->purchase_price)*$cartItem['quantity'];//50
                $seller_commission = ($product_profit * $product->shop->commission) / 100;// 2.5
                $seller_profit = $seller_commission; // 2.5
                $admin_profit = ($product_profit * $branch->commission) / 100; // 2.5
                $order_detail->seller_profit = $seller_profit;
                $order_detail->admin_profit = $admin_profit;
                $order_detail->branch_profit = $product_profit-($admin_profit+$seller_profit);//45

                $order_detail->affiliate_profit = 0;
                $affiliate_profit = 0;
                $affiliate_user = AffiliateUser::where('user_id', $user->referred_by)->first();
                if($user->referred_by && $affiliate_user){// check order user is referred
                    if(setAffiliateUserInOrder($user,$order->id)){ // check order within 24 hours
                        $order_detail->affiliate_profit = ($affiliate_user->bazar_profit * $order_detail->price) / 100;
                        $affiliate_profit = $order_detail->affiliate_profit;
                    }
                }
                $total_profit += $product_profit;
                $total_cost += $admin_profit+$affiliate_profit+$seller_profit;
                // end order profit


                $order_detail->purchase_price = $product->purchase_price*$cartItem['quantity'];
                $order_detail->quantity = $cartItem['quantity'];
                $order_detail->save();

                $product->num_of_sale = $product->num_of_sale + $cartItem['quantity'];
                $product->save();

                //======== Added By Kiron ==========
                $order->shipping_type = $cartItem['shipping_type'];
                if ($cartItem['shipping_type'] == 'pickup_point') {
                    $order->pickup_point_id = $cartItem['pickup_point'];
                }
                if ($cartItem['shipping_type'] == 'carrier') {
                    $order->carrier_id = $cartItem['carrier_id'];
                }

                // if ($product->added_by == 'seller' && $product->user->seller != null){
                //     $seller = $product->user->seller;
                //     $seller->num_of_sale += $cartItem['quantity'];
                //     $seller->save();
                // }
            }

        }

        if (strpos($request->payment_type, "manual_payment_") !== false) { // if payment type like  manual_payment_1 or  manual_payment_25 etc)
            $order->manual_payment = 1;
        }
        $admin_shipping_cost_commission = ($order->shipping_cost * $branch->commission) / 100;

        $order->grand_total = $subtotal + $tax + $shipping;
        $order->total_profit = $total_profit;
        $order->total_cost = $total_cost+$admin_shipping_cost_commission;

        $order->save();

        $combined_order->grand_total += $order->grand_total;
        $combined_order->save();

        Cart::where('user_id', auth()->user()->id)->delete();

        NotificationUtility::sendOrderPlacedNotification($order);


        $request->session()->put('combined_order_id', $combined_order->id);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */


    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        if ($order != null) {
            foreach ($order->orderDetails as $key => $orderDetail) {
                try {

                    $product_stock = ProductStock::where('product_id', $orderDetail->product_id)->where('variant', $orderDetail->variation)->first();
                    if ($product_stock != null) {
                        $product_stock->qty += $orderDetail->quantity;
                        $product_stock->save();
                    }
                } catch (\Exception $e) {
                }

                $orderDetail->delete();
            }
            $order->delete();
            flash(translate('Order has been deleted successfully'))->success();
        } else {
            flash(translate('Something went wrong'))->error();
        }
        return back();
    }

    public function bulk_order_delete(Request $request)
    {
        if ($request->id) {
            foreach ($request->id as $order_id) {
                $this->destroy($order_id);
            }
        }

        return 1;
    }

    public function order_details(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->save();
        return view('seller.order_details_seller', compact('order'));
    }

     public function update_delivery_status(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        if($order->delivery_status == $request->status){
            return 0;
        }
        $order->delivery_viewed = '0';
        $order->delivery_status = $request->status;

        if (Auth::user()->user_type == 'delivery_boy') {
            $delivery_boy_id = Auth::user()->id;
        }else if($order->delivery_boy){
            $delivery_boy_id = $order->delivery_boy->id;
        }
        if(empty($delivery_boy_id)){
            return 0;
        }
        $order->assign_delivery_boy = $delivery_boy_id;
        if(empty($order->payment_type)){
            $order->payment_type = 'cash_on_delivery';
        }
        $order->save();

        if($order->delivery_status == 'delivered') {
            $delivery_history = new DeliveryHistory;
            $delivery_history->branch_id         = $order->branch_id;
            $delivery_history->order_id         = $order->id;
            $delivery_history->delivery_boy_id  = $delivery_boy_id;
            $delivery_history->delivery_status  = $order->delivery_status;
            $delivery_history->payment_type = $order->payment_type;

            $delivery_boy = DeliveryBoy::where('user_id', $delivery_boy_id)->first();

            foreach ($order->orderDetails as $key => $orderDetail) {
                $orderDetail->delivery_status = $order->delivery_status;

                // if (addon_is_activated('affiliate_system')) {
                //     if ($orderDetail->product_referral_code) {
                //         $no_of_delivered = 0;
                //         $no_of_canceled = 0;

                //         if($request->status == 'delivered') {
                //             $no_of_delivered = $orderDetail->quantity;
                //         }
                //         if($request->status == 'cancelled') {
                //             $no_of_canceled = $orderDetail->quantity;
                //         }

                //         $referred_by_user = User::where('referral_code', $orderDetail->product_referral_code)->first();

                //         $affiliateController = new AffiliateController;
                //         $affiliateController->processAffiliateStats($referred_by_user->id, 0, 0, $no_of_delivered, $no_of_canceled);
                //     }
                // }
            }


            if ($order->payment_type == 'cash_on_delivery') {
                $delivery_history->earning = $order->total_profit+$order->shipping_cost; // order total profit
                $delivery_history->collection = $order->grand_total;
                if ($delivery_boy_id) {
                    $delivery_boy->total_collection += $order->grand_total;
                    $delivery_boy->total_earning += $order->total_profit+$order->shipping_cost; // order total profit
                    $delivery_boy->save();
                }
                $order->payment_status = 'paid';
                if ($order->commission_calculated == 0) {
                    calculateCommissionAffilationClubPoint($order);
                    $order->commission_calculated = 1;
                    // if($order->referred_by_user){
                    //     // affiliateCommission($order->id,$order->referred_by_user,$order->payment_status);
                    // }
                }
            }


            $order->delivery_history_date = date("Y-m-d H:i:s");

            $order->save();
            $delivery_history->save();
        }

        // if ($request->status == 'cancelled' && $order->payment_type == 'wallet') {
        //     $user = User::where('id', $order->user_id)->first();
        //     $user->balance += $order->grand_total;
        //     $user->save();
        // }

        // if (
        //     $order->payment_status == 'paid' &&
        //     $order->delivery_status == 'delivered' &&
        //     $order->commission_calculated == 0
        // ) {
        //     calculateCommissionAffilationClubPoint($order);
        //     // affiliateCommission($order->id,$order->referred_by_user,$order->payment_status);
        // }

        // if (Auth::user()->user_type == 'seller') {
        //     foreach ($order->orderDetails->where('seller_id', Auth::user()->id) as $key => $orderDetail) {
        //         $orderDetail->delivery_status = $request->status;
        //         $orderDetail->save();

        //         if ($request->status == 'cancelled') {
        //             $variant = $orderDetail->variation;
        //             if ($orderDetail->variation == null) {
        //                 $variant = '';
        //             }

        //             $product_stock = ProductStock::where('product_id', $orderDetail->product_id)
        //                 ->where('variant', $variant)
        //                 ->first();

        //             if ($product_stock != null) {
        //                 $product_stock->qty += $orderDetail->quantity;
        //                 $product_stock->save();
        //             }
        //         }
        //     }
        // } else {
            // foreach ($order->orderDetails as $key => $orderDetail) {

            //     $orderDetail->delivery_status = $request->status;
            //     $orderDetail->save();

            //     if ($request->status == 'cancelled') {
            //         $variant = $orderDetail->variation;
            //         if ($orderDetail->variation == null) {
            //             $variant = '';
            //         }

            //         $product_stock = ProductStock::where('product_id', $orderDetail->product_id)
            //             ->where('variant', $variant)
            //             ->first();

            //         if ($product_stock != null) {
            //             $product_stock->qty += $orderDetail->quantity;
            //             $product_stock->save();
            //         }
            //     }

                // if (addon_is_activated('affiliate_system')) {
                //     if (($request->status == 'delivered' || $request->status == 'cancelled') &&
                //         $orderDetail->product_referral_code
                //     ) {

                //         $no_of_delivered = 0;
                //         $no_of_canceled = 0;

                //         if ($request->status == 'delivered') {
                //             $no_of_delivered = $orderDetail->quantity;
                //         }
                //         if ($request->status == 'cancelled') {
                //             $no_of_canceled = $orderDetail->quantity;
                //         }

                //         $referred_by_user = User::where('referral_code', $orderDetail->product_referral_code)->first();

                //         $affiliateController = new AffiliateController;
                //         $affiliateController->processAffiliateStats($referred_by_user->id, 0, 0, $no_of_delivered, $no_of_canceled);
                //     }
                // }
            // }
        // }
        if($order->delivery_status === 'picked_up'){
            if (addon_is_activated('otp_system') && SmsTemplate::where('identifier', 'delivery_status_change')->first()->status == 1) {
                try {
                    SmsUtility::delivery_status_change(json_decode($order->shipping_address)->phone, $order);
                } catch (\Exception $e) {
                }
            }
        }

        //sends Notifications to user
        NotificationUtility::sendNotification($order, $request->status);
        if (get_setting('google_firebase') == 1 && $order->user->device_token != null) {
            $isSend = false;
            $request->device_token = $order->user->device_token;
            // $request->title = "Order updated !";
            // $status = str_replace("_", "", $order->delivery_status);
            // $request->text = " Your order {$order->code} has been {$status}";
            $request->title = "অর্ডার আপডেট ";
            // $status = str_replace("_", "", $order->delivery_status);
            $text = '';
            if($request->status == 'picked_up'){
                $isSend = true;
                $text = " আপনার অর্ডারটি নিশ্চিত করা হয়েছে। ডেলিভারি বয় {$delivery_boy->user->name} (ফোন: {$delivery_boy->user->phone}) অর্ডারটি সম্পন্ন করবেন। অর্ডার নাম্বারঃ {$order->code}";
            }else if($request->status == 'delivered'){
                $isSend = true;
                $text = " আপনার অর্ডারটি সফলভাবে সম্পন্ন করতে পেরে আমরা আনন্দিত।পরবর্তী অর্ডার এর অপেক্ষায় রইলাম। অর্ডার নাম্বারঃ {$order->code}";
            }elseif($request->status == 'cancelled'){
                $isSend = true;
                $text = " দু:খিত আপনার অর্ডারটি বাতিল করা হলো। আপনার নতুন অর্ডারের অপেক্ষায় রইলাম। অর্ডার নাম্বারঃ {$order->code}";
            }
            $request->text = $text;
            $request->type = "order";
            $request->id = $order->id;
            $request->user_id = $order->user->id;
            if($isSend){
                NotificationUtility::sendFirebaseNotification($request);
            }
        }


        // if (addon_is_activated('delivery_boy')) {
        //     if (Auth::user()->user_type == 'delivery_boy') {
        //         $deliveryBoyController = new DeliveryBoyController;
        //         $deliveryBoyController->store_delivery_history($order);
        //     }
        // }

        // flash(translate('Delivery status has been updated'))->success();
        // return redirect()->back();
        return 1;
    }

    public function update_tracking_code(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->tracking_code = $request->tracking_code;
        $order->save();

        return 1;
    }

    public function update_payment_status(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->payment_status_viewed = '0';
        $order->save();

        if (Auth::user()->user_type == 'seller') {
            foreach ($order->orderDetails->where('seller_id', Auth::user()->id) as $key => $orderDetail) {
                $orderDetail->payment_status = $request->status;
                $orderDetail->save();
            }
        } else {
            foreach ($order->orderDetails as $key => $orderDetail) {
                $orderDetail->payment_status = $request->status;
                $orderDetail->save();
            }
        }

        $status = 'paid';
        foreach ($order->orderDetails as $key => $orderDetail) {
            if ($orderDetail->payment_status != 'paid') {
                $status = 'unpaid';
            }
        }
        $order->payment_status = $status;
        $order->save();


        affiliateCommission($order->id,$order->referred_by_user,$order->payment_status);

        //sends Notifications to user
        NotificationUtility::sendNotification($order, $request->status);
        if (get_setting('google_firebase') == 1 && $order->user->device_token != null) {
            $request->device_token = $order->user->device_token;
            $request->title = "Order updated !";
            $status = str_replace("_", "", $order->payment_status);
            $request->text = " Your order {$order->code} has been {$status}";

            $request->type = "order";
            $request->id = $order->id;
            $request->user_id = $order->user->id;

            NotificationUtility::sendFirebaseNotification($request);
        }


        if (addon_is_activated('otp_system') && SmsTemplate::where('identifier', 'payment_status_change')->first()->status == 1) {
            try {
                SmsUtility::payment_status_change(json_decode($order->shipping_address)->phone, $order);
            } catch (\Exception $e) {
            }
        }
        return 1;
    }

    public function assign_delivery_boy(Request $request)
    {
        if (addon_is_activated('delivery_boy')) {

            $order = Order::findOrFail($request->order_id);
            $order->assign_delivery_boy = $request->delivery_boy;
            $order->delivery_history_date = date("Y-m-d H:i:s");
            $order->save();

            $delivery_history = \App\Models\DeliveryHistory::where('order_id', $order->id)
                ->where('delivery_status', $order->delivery_status)
                ->first();

            if (empty($delivery_history)) {
                $delivery_history = new \App\Models\DeliveryHistory;

                $delivery_history->order_id = $order->id;
                $delivery_history->delivery_status = $order->delivery_status;
                $delivery_history->payment_type = $order->payment_type;
            }
            $delivery_history->delivery_boy_id = $request->delivery_boy;

            $delivery_history->save();

            if (env('MAIL_USERNAME') != null && get_setting('delivery_boy_mail_notification') == '1') {
                $array['view'] = 'emails.invoice';
                $array['subject'] = translate('You are assigned to delivery an order. Order code') . ' - ' . $order->code;
                $array['from'] = env('MAIL_FROM_ADDRESS');
                $array['order'] = $order;

                try {
                    Mail::to($order->delivery_boy->email)->queue(new InvoiceEmailManager($array));
                } catch (\Exception $e) {
                }
            }

            if (addon_is_activated('otp_system') && SmsTemplate::where('identifier', 'assign_delivery_boy')->first()->status == 1) {
                try {
                    SmsUtility::assign_delivery_boy($order->delivery_boy->phone, $order->code);
                } catch (\Exception $e) {
                }
            }
        }

        return 1;
    }

    public function update_quantity(Request $request,$id){
        if(!empty($id) && $request->quantity[$id] >=0){
            $order_detail = OrderDetail::findOrFail($id);
            $order = Order::findOrFail($order_detail->order_id);
            $shop = Shop::where('user_id',$order_detail->seller_id)->first();
            $user = User::find($order_detail->user_id);
            $product = Product::find($order_detail->product_id);

            $old_quantity = $order_detail->quantity;
            $old_seller_profit = $order_detail->seller_profit;
            $old_branch_profit = $order_detail->branch_profit;
            $old_affiliate_profit = $order_detail->affiliate_profit;
            $old_admin_profit = $order_detail->admin_profit;

            $old_product_profit = $order_detail->price-$order_detail->purchase_price;
            $old_product_cost = $old_admin_profit+$old_affiliate_profit+$old_seller_profit;

            // $old_total_profit = $order->total_profit-$old_total_profit;
            // $old_total_cost = $order->total_cost-$old_total_cost;
            $old_total_profit = $order->total_profit-$old_product_profit;
            $old_total_cost = $order->total_cost-$old_product_cost;

            $old_price = $order_detail->price;
            $grand_total = $order->grand_total-$old_price;

            if($old_price == 0){
                $old_price  = $product->unit_price;
                $order_detail->purchase_price = $product->purchase_price;
                $old_quantity = $request->quantity[$id];
            }

            $old_unit_price =  $old_price/$old_quantity;
            $old_purchase_price =  $order_detail->purchase_price/$old_quantity;

            $new_quantity = $request->quantity[$id];
            // set price with new quantity
            $order_detail->quantity = $new_quantity;
            $order_detail->price = $old_unit_price*$new_quantity;
            $order_detail->purchase_price = $old_purchase_price*$new_quantity;

            // start order profit
            $product_profit = ($old_unit_price-$old_purchase_price)*$new_quantity;
            $seller_commission = ($product_profit * $shop->commission) / 100;
            $seller_profit = $seller_commission;
            $admin_profit = ($product_profit * $user->userBranch->commission) / 100; // 2.5
            $order_detail->seller_profit = $seller_profit;
            $order_detail->admin_profit = $admin_profit;
            $order_detail->branch_profit = $product_profit-($admin_profit+$seller_profit);;


            $order_detail->affiliate_profit = 0;
            $affiliate_profit = 0;
            $affiliate_user = AffiliateUser::where('user_id', $user->referred_by)->first();
            if($user->referred_by && $affiliate_user){// check order user is referred
                if(setAffiliateUserInOrder($user,$order->id)){ // check order within 24 hours
                    $order_detail->affiliate_profit = ($affiliate_user->bazar_profit * $order_detail->price) / 100;
                    $affiliate_profit = $order_detail->affiliate_profit;
                }
            }

            $order_detail->save();

            $old_total_profit += $product_profit;
            $old_total_cost += $admin_profit+$affiliate_profit+$seller_profit;
            // if($new_quantity == 0){
            //     $order->total_profit = 0;
            //     $order->total_cost = 0;
            // }else{
            // }
            $order->total_profit = $old_total_profit;
            $order->total_cost = $old_total_cost;
            $order->grand_total = $grand_total+$order_detail->price;

            $order->save();
            // end order profit

            flash(translate('Quantity update successfully'))->success();
            return back();
        }
        flash(translate('Quantity can\'t update'))->warning();
        return back();
    }

    public function add_product_form(Request $request) {
        $order_id = $request->id;
        return view('backend.sales.add_product_form', compact('order_id'));
    }

    public function add_product_save(Request $request) {
        $order_id = $request->order_id;
        $product_id = $request->product_id;
        $quantity = $request->quantity;

        $order = Order::findOrFail($order_id);
        $product = Product::find($product_id);
        $user = User::find($order->user_id);
        $branch = Branch::find($user->branch_id);

        $cartItem = [
            'variation' => null,
            'quantity' => $quantity
        ];

        if(!empty($product) && !empty($order)){
            $order_detail = OrderDetail::where('order_id',$order_id)->first();
            $new_detail = new OrderDetail;
            $new_detail->user_id = $order_detail->user_id;
            $new_detail->order_id = $order_id;
            $new_detail->seller_id = $product->user_id;
            $new_detail->product_id = $product->id;
            $new_detail->combined_order_id = $order_detail->combined_order_id;
            $new_detail->code = $order_detail->code;
            $new_detail->quantity = $quantity;

            $price = cart_product_price($cartItem, $product, false, false);
            $tax = cart_product_tax($cartItem, $product,false) * $quantity;

            $new_detail->price = $price;
            $new_detail->purchase_price = $product->purchase_price*$quantity;
            $new_detail->tax = $tax;
            $new_detail->shipping_type = $order_detail->shipping_type;
            $new_detail->product_referral_code = '';

            // start order profit
            $product_profit = ($product->unit_price-$product->purchase_price)*$quantity;//50
            $seller_commission = ($product_profit * $product->shop->commission) / 100;// 2.5
            $seller_profit = $seller_commission; // 2.5
            $admin_profit = ($product_profit * $branch->commission) / 100; // 2.5
            $new_detail->seller_profit = $seller_profit;
            $new_detail->admin_profit = $admin_profit;
            $new_detail->branch_profit = $product_profit-($admin_profit+$seller_profit);//45

            $new_detail->affiliate_profit = 0;
            $affiliate_profit = 0;
            $affiliate_user = AffiliateUser::where('user_id', $user->referred_by)->first();
            if($user->referred_by && $affiliate_user){// check order user is referred
                if(setAffiliateUserInOrder($user,$order->id)){ // check order within 24 hours
                    $new_detail->affiliate_profit = ($affiliate_user->bazar_profit * $order_detail->price) / 100;
                    $affiliate_profit = $new_detail->affiliate_profit;
                }
            }

            $total_profit = $product_profit;
            $total_cost = $admin_profit+$affiliate_profit+$seller_profit;
            // end order profit

            $new_detail->save();

            $order->grand_total = $order->grand_total + $price;
            $order->total_profit = $order->total_profit+$total_profit;
            $order->total_cost = $order->total_cost + $total_cost;
            $order->save();

            $combined_order = CombinedOrder::find($order_detail->combined_order_id);
            $combined_order->grand_total = $order->grand_total;
            $combined_order->save();

            flash(translate('Add product successfully'))->success();
            return back();
        }
        flash(translate('Can\'t add product'))->warning();
        return back();
    }
}
