<?php

namespace App\Http\Resources\V2;

use App\Models\Shop;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DeliveryBoyPurchaseHistoryItemsCollection extends ResourceCollection
{
    public function toArray($request)
    {
        $groupBySeller = $this->collection->map(function ($item,$index) {
            $items = [];
            $total_price = 0;
            $total_profit = 0;
            foreach ($item as $key => $single) {
                $refund_section = false;
                $refund_button = false;
                $refund_label = "";
                $refund_request_status = 99;
                if (addon_is_activated('refund_request')) {
                    $refund_section = true;
                    $no_of_max_day = get_setting('refund_request_time');
                    $last_refund_date = $single->created_at->addDays($no_of_max_day);
                    $today_date = \Carbon\Carbon::now();
                    if ($single->product != null &&
                    $single->product->refundable != 0 &&
                    $single->refund_request == null &&
                        $today_date <= $last_refund_date &&
                        $single->payment_status == 'paid' &&
                        $single->delivery_status == 'delivered') {
                        $refund_button = true;
                    } else if ($single->refund_request != null && $single->refund_request->refund_status == 0) {
                        $refund_label = "Pending";
                        $refund_request_status = $single->refund_request->refund_status;
                    } else if ($single->refund_request != null && $single->refund_request->refund_status == 2) {
                        $refund_label = "Rejected";
                        $refund_request_status = $single->refund_request->refund_status;
                    } else if ($single->refund_request != null && $single->refund_request->refund_status == 1) {
                        $refund_label = "Approved";
                        $refund_request_status = $single->refund_request->refund_status;
                    } else if ($single->product->refundable != 0) {
                        $refund_label = "N/A";
                    } else {
                        $refund_label = "Non-refundable";
                    }
                }
                $total_price += $single->price;
                $total_profit += $single->purchase_price;

                array_push($items,
                 [
                    'id' => $single->id,
                    'product_id' => $single->product->id,
                    'product_name' => $single->product->name,
                    'variation' => $single->variation,
                    'price' => format_price($single->price),
                    'tax' => format_price($single->tax),
                    'shipping_cost' => format_price($single->shipping_cost),
                    'coupon_discount' => format_price($single->coupon_discount),
                    'quantity' => (int)$single->quantity,
                    'unit' => $single->product->unit,
                    'weight' => (int)$single->product->weight,
                    'new_weight' => strval($single->product->weight*$single->quantity),
                    'payment_status' => $single->payment_status,
                    'payment_status_string' => ucwords(str_replace('_', ' ', $single->payment_status)),
                    'delivery_status' => $single->delivery_status,
                    'delivery_status_string' => $single->delivery_status == 'pending' ? "Order Placed" : ucwords(str_replace('_', ' ', $single->delivery_status)),
                    'refund_section' => $refund_section,
                    'refund_button' => $refund_button,
                    'refund_label' => $refund_label,
                    'refund_request_status' => $refund_request_status,
                 ]);
            }
            $shop = Shop::where('user_id',$index)->first();
            return [
                'seller_id'=>$index,
                'shop_name'=>$shop->name ?? '',
                'total_price'=> format_price($total_price),
                'profit'=> format_price($total_profit),
                'items' => $items,
            ];
        });
        return $groupBySeller;
    }

    public function with($request)
    {
        return [
            'success' => true,
            'status' => 200
        ];
    }
}
