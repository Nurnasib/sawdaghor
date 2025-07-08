<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\CustomerCollection;
use App\Models\Address;
use App\Models\AffiliateLog;
use App\Models\AffiliateUser;
use App\Models\BusinessSetting;
use App\Models\User;
use Illuminate\Http\Request;


class CustomerController extends Controller
{
    public function show()
    {
        $user = User::where("id",auth()->user()->id)->where("user_type","customer")->get();
        return new CustomerCollection($user);
    }
    public function check()
    {
        $user = auth()->user();
        if(!($user->country_id) || !($user->state_id) || !($user->city_id) || !($user->branch_id) || !($user->address) || !($user->name)){
           return response()->json(['status'=> false]);
        }

        return response()->json([
            'status'=> true,
            'country'=> $user->country->name ?? "",
            'state'=> $user->state->name ?? "",
            'city'=> $user->city->name ?? "",
            'address'=> $user->address,
        ]);

        return new CustomerCollection($user);
    }

    public function addressetup(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'country_id' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'branch_id' => 'required',
            'address' => 'required',
            'referral_code' => 'nullable',
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        $user->country_id = $request->country_id;
        $user->state_id = $request->state_id;
        $user->city_id = $request->city_id;
        $user->branch_id = $request->branch_id;
        $user->address = $request->address;

        if ($user->email != null) {
            if (BusinessSetting::where('type', 'email_verification')->first()->value != 1) {
                $user->email_verified_at = date('Y-m-d H:m:s');
            }
        }
        $user->save();


        $this->createDefaultShippingAddress($request,$user->id); // create default shipping address for customer


        if($request->referral_code){
            $this->referralUser($request,$user->id);
        }

        return response()->json([
            'result' => true,
            'message' => translate('Address Fill Up done.'),
            'user_id' => $user->id
        ], 201);
    }

    public function createDefaultShippingAddress($request,$user_id)
    {
        $address = new Address();
        $address->user_id = $user_id;
        $address->address = $request->address;
        $address->phone = auth()->user()->phone;
        $address->country_id = $request->country_id;
        $address->state_id = $request->state_id;
        $address->city_id = $request->city_id;
        if(!empty($request->latitude)){
            $address->latitude = $request->latitude;
            $address->longitude = $request->longitude;
        }
        $address->set_default = 1;
        return $address->save();
    }

    public function referralUser($request,$user_id){
        $referred_by_user = User::where('referral_code', $request->referral_code)->first();
        $user = User::find($user_id);
        if($referred_by_user != null && $referred_by_user->branch_id==$user->branch_id){ // check both user same branch
            $user->referred_by = $referred_by_user->id;
            $user->save();

            $affiliate_user = AffiliateUser::where('user_id', $referred_by_user->id)->first();

            $affiliate_log = new AffiliateLog();
            $affiliate_log->branch_id = $user->branch_id;
            $affiliate_log->user_id = $user->id;
            $affiliate_log->referred_by_user = $referred_by_user->id;
            $affiliate_log->amount = $affiliate_user->referral_profit;
            $affiliate_log->affiliate_type = "referral_user";
            $affiliate_log->status = 0;
            $affiliate_log->save();
        }
    }
}
