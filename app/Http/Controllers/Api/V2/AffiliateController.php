<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\ReferralUserOrderHistory;
use App\Http\Resources\V2\ReferralUserHistory;
use App\Http\Resources\V2\UserCollection;
use Auth;
use App\Models\AffiliateUser;
use App\Models\Order;
use App\Models\User;


class AffiliateController extends Controller
{

    /**
     * Show the list of assigned delivery by the admin.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */

    public function dashboard_summary($id)
    {
        $affiliateUser = AffiliateUser::where('user_id', $id)->first();
        return response()->json([
            'earning' => format_price($affiliateUser->balance),
            'refferal_user' => User::where('referred_by', $id)->count(),
        ]);
    }

    public function refferal_users($id)
    {
        $user =  User::where('referred_by', $id)->whereHas('affiliate_single',function($query) use ($id){
            $query->where('affiliate_type', 'referral_user');
        })->latest()->paginate(10);
        return new ReferralUserHistory($user);
    }

    public function refferal_orders($id)
    {
        $order =  Order::where('referred_by_user', $id)->whereHas('affiliate_log',function($query) use ($id){
                $query->where('affiliate_type', 'order');
            })->latest()->paginate(10);
        return new ReferralUserOrderHistory($order);
    }

}
