<?php

namespace App\Http\Resources\V2\Seller;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\Auth;

class OrderDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $shipping_address = json_decode($this->shipping_address);
        return [
            'order_code'        => $this->code,
            'total'             => format_price($this->orderDetails->where('seller_id',auth()->user()->id)->sum('purchase_price')),
            'order_date'        => date('d-m-Y', strtotime($this->created_at)),
            'payment_status'    => $this->payment_status,
            'payment_type' => ucwords(str_replace('_', ' ', $this->payment_type)),
            'delivery_status'   => $this->delivery_status,
            'shipping_type'     => $this->shipping_type,
            'payment_method'    => $this->payment_type,
            'shipping_address'  => $shipping_address,
            'shipping_cost'     => '0',//format_price($this->orderDetails->sum('shipping_cost')),
            'subtotal'          => '0',//format_price($this->orderDetails->sum('price')),
            'coupon_discount'   => '0',//format_price($this->coupon_discount),
            'tax'               => format_price($this->tax),
            'order_items'       => OrderItemResource::collection($this->orderDetails->where('seller_id',auth()->user()->id))
        ];
    }
}
