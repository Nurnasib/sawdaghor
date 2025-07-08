<?php

namespace App\Http\Controllers;

use App\Models\CommissionHistory;
use Illuminate\Http\Request;
use App\Models\SellerWithdrawRequest;
use App\Models\Payment;
use App\Models\Shop;
use App\Models\Branch;
use Session;
use App\Models\Product;
use App\Models\AffiliateLog;
use App\Models\AffiliateUser;


class CommissionController extends Controller
{
    //redirect to payment controllers according to selected payment gateway for seller payment
    public function pay_to_seller(Request $request)
    {
        $data['shop_id'] = $request->shop_id;
        $data['amount'] = $request->amount;
        $data['payment_method'] = $request->payment_option;
        $data['payment_withdraw'] = $request->payment_withdraw;
        $data['withdraw_request_id'] = $request->withdraw_request_id;

        if ($request->txn_code != null) {
            $data['txn_code'] = $request->txn_code;
        }
        else {
            $data['txn_code'] = null;
        }

        $request->session()->put('payment_type', 'seller_payment');
        $request->session()->put('payment_data', $data);

        if ($request->payment_option == 'cash') {
            return $this->seller_payment_done($request->session()->get('payment_data'), null);
        }
        elseif ($request->payment_option == 'bank_payment') {
            return $this->seller_payment_done($request->session()->get('payment_data'), null);
        }
        else {
            $payment_data = $request->session()->get('payment_data');

            $shop = Shop::findOrFail($payment_data['shop_id']);
            $shop->profit = $shop->profit + $payment_data['amount'];
            $shop->save();

            $payment = new Payment;
            $payment->branch_id = $shop->branch_id;
            $payment->seller_id = $shop->user->id;
            $payment->amount = $payment_data['amount'];
            $payment->payment_method = 'Seller paid to admin';
            $payment->txn_code = $payment_data['txn_code'];
            $payment->payment_details = null;
            $payment->save();

            flash(translate('Payment completed'))->success();
            return redirect()->route('sellers.index');
        }
    }

    //redirects to this method after successfull seller payment
    public function seller_payment_done($payment_data, $payment_details){
        $shop = Shop::findOrFail($payment_data['shop_id']);
        $shop->profit = $shop->profit - $payment_data['amount'];
        $shop->save();

        $payment = new Payment;
        $payment->seller_id = $shop->user->id;
        $payment->amount = $payment_data['amount'];
        $payment->payment_method = $payment_data['payment_method'];
        $payment->txn_code = $payment_data['txn_code'];
        $payment->payment_details = $payment_details;
        $payment->save();

        if ($payment_data['payment_withdraw'] == 'withdraw_request') {
            $seller_withdraw_request = SellerWithdrawRequest::findOrFail($payment_data['withdraw_request_id']);
            $seller_withdraw_request->status = '1';
            $seller_withdraw_request->viewed = '1';
            $seller_withdraw_request->save();
        }

        Session::forget('payment_data');
        Session::forget('payment_type');

        if ($payment_data['payment_withdraw'] == 'withdraw_request') {
            flash(translate('Payment completed'))->success();
            return redirect()->route('withdraw_requests_all');
        }
        else {
            flash(translate('Payment completed'))->success();
            return redirect()->route('sellers.index');
        }
    }

    //calculate commission after payment
    public function calculateCommission($order){
        if ($order->payment_type == 'cash_on_delivery') {
            $seller_profit = 0;
            $branch_profit = 0;
            $total_price = 0;
            $branch = Branch::find($order->branch_id);
            foreach ($order->orderDetails as $orderDetail) {
                $orderDetail->payment_status = 'paid';
                $orderDetail->save();
                $commission_percentage = 0;

                // if(get_setting('vendor_commission_activation')){
                //     if (get_setting('category_wise_commission')) {
                //         $commission_percentage = $orderDetail->product->category->commision_rate;
                //     } else if ($orderDetail->product->user->user_type == 'seller') {
                //         $commission_percentage = get_setting('vendor_commission');
                //     }
                // }
                // if ($orderDetail->product->user->user_type == 'seller') {
                    $seller = $orderDetail->product->user->shop;
                    // $branch_earning = ($orderDetail->price * $commission_percentage) / 100;
                    
                    $seller_profit += $orderDetail->seller_profit;
                    $branch_profit += $orderDetail->branch_profit;
                    $seller->profit += $orderDetail->seller_profit;
                    $seller->save();

                    // $commission_history = new CommissionHistory;
                    // $commission_history->order_id = $order->id;
                    // $commission_history->branch_id = $order->branch_id;

                    // $commission_history->order_detail_id = $orderDetail->id;
                    // $commission_history->seller_id = $orderDetail->seller_id;
                    // $commission_history->admin_earning =  (( $branch_profit+$seller_profit) * $branch->commission) / 100;
                    // $commission_history->branch_earning = $branch_profit;
                    // $commission_history->seller_earning = $seller_profit;
                    // $commission_history->affiliate_earning = 0;
                    // $commission_history->price = $orderDetail->price;
                    
                    // if($order->referred_by_user){
                    //     $affiliate_user = AffiliateUser::where('user_id', $order->referred_by_user)->first();
                    //     $percentageAmount = ($affiliate_user->bazar_profit * $orderDetail->price) / 100;
                    //     $commission_history->affiliate_earning = $percentageAmount;
                    //     $this->setAffiliateLog($order,$orderDetail->id,$percentageAmount);
                    // }
                    
                    // $commission_history->save();

                // }

                $total_price += $orderDetail->price;
            }
            $commission_history = CommissionHistory::where('order_id',$order->id)->first();
            if(empty($commission_history)){
                $commission_history = new CommissionHistory;
            }
            $commission_history->order_id = $order->id;
            $commission_history->branch_id = $order->branch_id;

            // $commission_history->order_detail_id = $orderDetail->id;
            // $commission_history->seller_id = $orderDetail->seller_id;
            $commission_history->admin_earning =  (($order->total_profit+$order->shipping_cost) * $branch->commission) / 100;
            $commission_history->branch_earning = $branch_profit;
            $commission_history->seller_earning = $seller_profit;
            $commission_history->affiliate_earning = 0;
            $commission_history->price = $total_price;
            
            if($order->referred_by_user){
                $affiliate_user = AffiliateUser::where('user_id', $order->referred_by_user)->first();
                $percentageAmount = ($affiliate_user->bazar_profit * $total_price) / 100;
                $commission_history->affiliate_earning = $percentageAmount;
                $this->setAffiliateLog($order,$percentageAmount);
            }
            
            $commission_history->save();

            $branch->profit += $branch_profit+$order->shipping_cost;
            $branch->du_to_admin += $commission_history->admin_earning;
            $branch->save();

            $incomeExpenditure = new IncomeExpenditureController;
            $incomeExpenditure->calculateOrderIncomeAndExpenditure($order);
        }
        else{
            foreach ($order->orderDetails as $orderDetail) {
                $orderDetail->payment_status = 'paid';
                $orderDetail->save();
                $commission_percentage = 0;

                if(get_setting('vendor_commission_activation')){
                    if (get_setting('category_wise_commission')) {
                        $commission_percentage = $orderDetail->product->category->commision_rate;
                    } else if ($orderDetail->product->user->user_type == 'seller') {
                        $commission_percentage = get_setting('vendor_commission');
                    }
                }

                if ($orderDetail->product->user->user_type == 'seller') {
                    $seller = $orderDetail->product->user->shop;
                    $branch_earning = ($orderDetail->price * $commission_percentage)/100;

                    if (get_setting('product_manage_by_admin') == 1) {
                        $seller_earning = ($orderDetail->tax + $orderDetail->price) - $branch_earning;
                        $seller->profit += $seller_earning;
                    } else {
                        $seller_earning = ($orderDetail->tax + $orderDetail->shipping_cost + $orderDetail->price) - $branch_earning;
                        $seller->profit += $seller_earning;
                    }
                    $seller->save();

                    $commission_history = new CommissionHistory;
                    $commission_history->order_id = $order->id;
                    $commission_history->order_detail_id = $orderDetail->id;
                    $commission_history->seller_id = $orderDetail->seller_id;
                    $commission_history->branch_earning = $branch_earning;
                    $commission_history->seller_earning = $seller_earning;

                    $commission_history->save();
                }
            }
            if($order->shop != null){
                $seller->profit -= $order->coupon_discount;
                $seller->save();
            }
        }
    }

    public function setAffiliateLog($order,$percentageAmount){
        $affiliate_log = new AffiliateLog;
        $affiliate_log->branch_id = $order->branch_id;
        $affiliate_log->user_id = $order->user_id;
        $affiliate_log->order_id = $order->id;
        // $affiliate_log->order_detail_id = $order_detail_id;
        $affiliate_log->referred_by_user = $order->referred_by_user;
        $affiliate_log->amount = $percentageAmount;
        $affiliate_log->affiliate_type = "order";
        $affiliate_log->status = 1;
        $affiliate_log->save();

        $affiliate_user = AffiliateUser::where('user_id', $affiliate_log->referred_by_user)->first();
        $affiliate_user->balance = $affiliate_user->balance+$percentageAmount;
        $affiliate_user->save();
    }
}
