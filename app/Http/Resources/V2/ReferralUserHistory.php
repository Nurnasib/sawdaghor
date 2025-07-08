<?php

namespace App\Http\Resources\V2;

use DateTime;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Carbon;
class ReferralUserHistory extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => $this->collection->map(function($data) {

                $start_date = Carbon::now()->addHours(-24);
                $left_time = Carbon::parse( $start_date )->diffInHours( $data->created_at );
                return [
                    'id' => (integer) $data->id,
                    'name' => $data->name,
                    'type' => $data->user_type,
                    'email' => $data->email,
                    'phone' => $data->phone,
                    'referral_amount' => $data->affiliate_single ?  format_price($data->affiliate_single->amount) : '',
                    // 'left_time' => $data->created_at->diffInHours() < 25 ? (string)$data->created_at->diffInHours().' ঘন্টা' : '',
                    'left_time' => $left_time > 24 ? '': $left_time.' ঘন্টা',
                    'join_date' => date("d-m-Y", strtotime($data->created_at)),
                ];
            })
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
            'status' => 200
        ];
    }
}
