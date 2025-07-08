<?php

namespace App\Http\Controllers\Api\V2;

use App\Models\Address;
use App\Models\AffiliateLog;
use App\Models\AffiliateUser;
use App\Models\Branch;
use DateTime;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;
use App\Models\OrderDetail;
// use App\Models\Coupon;f
// use App\Models\CouponUsage;
// use App\Models\BusinessSetting;
use App\Models\User;
use DB;
use \App\Utility\NotificationUtility;
use App\Models\CombinedOrder;
class OrderController extends Controller
{
    public function store(Request $request, $set_paid = false)
    {
        $cartItems = Cart::where('user_id', auth()->user()->id)->get();
        $branch = Branch::find(auth()->user()->branch_id);
        if ($cartItems->isEmpty()) {
            return response()->json([
                'combined_order_id' => 0,
                'result' => false,
                'message' => translate('Cart is Empty')
            ]);
        }

        $user = User::find(auth()->user()->id);


        $address = Address::where('id', $cartItems->first()->address_id)->first();
        $shippingAddress = [];
        if ($address != null) {
            $shippingAddress['name']        = $user->name;
            $shippingAddress['email']       = $user->email;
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
        $combined_order->user_id = $user->id;
        $combined_order->shipping_address = json_encode($shippingAddress);
        $combined_order->save();


        $order = new Order;
        $order->combined_order_id = $combined_order->id;
        $order->user_id = $user->id;
        $order->shipping_address = $combined_order->shipping_address;

        // $order->shipping_type = $cartItems->first()->shipping_type;
        // if ($cartItems->first()->shipping_type == 'pickup_point') {
        //     $order->pickup_point_id = $cartItems->first()->pickup_point;
        // }
        $order_code = date('Ymd-His') . rand(10, 99);
        $order->payment_type = $request->payment_type;
        $order->delivery_viewed = '0';
        $order->payment_status_viewed = '0';
        $order->code = $order_code;
        $order->date = strtotime('now');
        if($set_paid){
            $order->payment_status = 'paid';
        }else{
            $order->payment_status = 'unpaid';
        }

        $order->branch_id = $user->branch_id;
        $order->shipping_cost = $branch->delivery_fee;
        $shipping = $branch->delivery_fee;;

        $order->save();

        $subtotal = 0;
        $tax = 0;
        $coupon_discount = 0;
        $product_price = 0;
        $total_profit = 0;
        $total_cost = 0;
        // $seller_profit = 0;
        // $branch_profit = 0;

        $seller_products = array();
        foreach ($cartItems as $cartItem) {
            $product_ids = array();
            $product = Product::find($cartItem['product_id']);
            if (isset($seller_products[$product->user_id])) {
                $product_ids = $seller_products[$product->user_id];
            }
            array_push($product_ids, $cartItem);
            $seller_products[$product->user_id] = $product_ids;
        }

        foreach ($seller_products as $seller_product) {
            // $seller_id = 0;
            //Order Details Storing
            foreach ($seller_product as $key => $cartItem) {
                $product = Product::find($cartItem['product_id']);

                $subtotal += cart_product_price($cartItem, $product, false, false);
                $tax += cart_product_tax($cartItem, $product,false);
                $coupon_discount += $cartItem['discount'];

                // $seller_id = $product->user_id;
                // $seller_profit += $product->profit;
                // $branch_profit += ($product->unit_price-$product->purchase_price)-$product->profit;
                // print_r(cart_product_price($cartItem, $product, false, false));
                // TODO: we don't want product quantity
                // $product_variation = $cartItem['variation'];
                // $product_stock_qty = $product->current_stock; // empty variation
                // $product_stock = $product->stocks->where('variant', $product_variation)->first();
                // if(!empty($product_stock)){
                //     $product_stock_qty = $product_stock->qty;
                // }
                // if ($product->digital != 1 && $cartItem['quantity'] > $product_stock_qty) {
                //     $order->delete();
                //     $combined_order->delete();
                //     return response()->json([
                //         'combined_order_id' => 0,
                //         'result' => false,
                //         'message' => translate('The requested quantity is not available for ') . $product->name
                //     ]);
                // } elseif ($product->digital != 1 && !empty($product_stock)) {
                //     $product_stock->qty -= $cartItem['quantity'];
                //     $product_stock->save();
                // }else{
                //     $product->current_stock -= $cartItem['quantity']; // empty variation
                // }


                $order_detail = new OrderDetail;
                $order_detail->user_id = $user->id;
                $order_detail->order_id = $order->id;
                $order_detail->seller_id = $product->user_id;
                $order_detail->product_id = $product->id;
                $order_detail->combined_order_id = $combined_order->id;
                $order_detail->code = $order_code;
                // $order_detail->variation = $product_variation;
                $order_detail->price = cart_product_price($cartItem, $product, false, false);
                $order_detail->tax = cart_product_tax($cartItem, $product,false) * $cartItem['quantity'];
                $order_detail->shipping_type = $cartItem['shipping_type'];
                $order_detail->product_referral_code = $cartItem['product_referral_code'];
                // if ($cartItem['shipping_type'] == 'pickup_point') {
                //     $order_detail->pickup_point_id = $cartItem['pickup_point'];
                // }
                //End of storing shipping cost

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

                // if (addon_is_activated('affiliate_system')) {
                //     if ($order_detail->product_referral_code) {
                //         $referred_by_user = User::where('referral_code', $order_detail->product_referral_code)->first();

                //         $affiliateController = new AffiliateController;
                //         $affiliateController->processAffiliateStats($referred_by_user->id, 0, $order_detail->quantity, 0, 0);
                //     }
                // }
            }


            // if ($seller_product[0]->coupon_code != null) {
            //     // if (Session::has('club_point')) {
            //     //     $order->club_point = Session::get('club_point');
            //     // }
            //     $order->coupon_discount = $coupon_discount;
            //     $order->grand_total -= $coupon_discount;

            //     $coupon_usage = new CouponUsage;
            //     $coupon_usage->user_id = $user->id;
            //     $coupon_usage->coupon_id = Coupon::where('code', $seller_product[0]->coupon_code)->first()->id;
            //     $coupon_usage->save();
            // }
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

        // if (
        //     $request->payment_type == 'cash_on_delivery'
        //     || $request->payment_type == 'wallet'
        //     || strpos($request->payment_type, "manual_payment_") !== false // if payment type like  manual_payment_1 or  manual_payment_25 etc
        // ) {
        NotificationUtility::sendOrderPlacedNotification($order);
        // }


        return response()->json([
            'combined_order_id' => $combined_order->id,
            'result' => true,
            'message' => translate('Your order has been placed successfully')
        ]);
    }

}
