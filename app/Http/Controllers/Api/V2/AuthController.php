<?php

/** @noinspection PhpUndefinedClassInspection */

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\IncomeExpenditureController;
use App\Http\Controllers\OTPVerificationController;
use App\Models\Address;
use App\Models\AffiliateLog;
use App\Models\AffiliateUser;
use App\Models\BusinessSetting;
use App\Notifications\EmailVerificationNotification;
use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\AppEmailVerificationNotification;
use Hash;
use Socialite;
use App\Models\Cart;
use App\Models\Branch;
use App\Models\Shop;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{
    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email_or_phone' => 'required',
            'branch_id' => 'required',
            'password' => 'required',
        ]);

        $request->remember = "on";

        if($request->user_type == 'seller'){
            $user_type = $request->user_type;
        }else{
            $user_type = "customer";
        }


        if (User::where('phone', $request->email_or_phone)->where('user_type', $user_type)->first() != null) {
            return response()->json([
                'result' => false,
                'message' => translate('User already exists.'),
                'user_id' => 0
            ], 201);
        }

        $user = new User([
            'name' => $request->name,
            'phone' => $request->email_or_phone,
            'password' => bcrypt($request->password),
            'verification_code' => rand(100000, 999999),
            'country_id' => $request->country_id,
            'state_id' => $request->state_id,
            'city_id' => $request->city_id,
            'branch_id' => $request->branch_id,
            'address' => $request->address,
            'user_type' => $user_type,
        ]);

        $user->email_verified_at = null;
        if ($user->email != null) {
            if (BusinessSetting::where('type', 'email_verification')->first()->value != 1) {
                $user->email_verified_at = date('Y-m-d H:m:s');
            }
        }
        if($user_type == "seller"){// TODO: disable verification for seller
            $user->email_verified_at = date('Y-m-d H:m:s');
        }
        $user->save();

        //create token
        $user->createToken('tokens')->plainTextToken;

        if($user_type == "customer"){

            $this->createDefaultShippingAddress($request,$user->id); // create default shipping address for customer

            if ($user->email_verified_at == null) {
                $this->sendCode($request->register_by,$user);
            }
        }

        if($request->referral_code){
            $this->referralUser($request,$user->id);
        }

        // for seller
        if($user_type == "seller"){
            $this->createShop($request,$user);
        }

        return response()->json([
            'result' => true,
            'message' => translate('Registration Successful. Please verify and log in to your account.'),
            'user_id' => $user->id
        ], 201);
    }

    protected function sendCode($verify_by,$user){
        $user = User::where('id', $user->id)->first();
        $user->verification_code = rand(100000, 999999);
        if ($verify_by == 'email') {
            try {
                $user->notify(new AppEmailVerificationNotification());
            } catch (\Exception $e) {
            }
        } else {
            // TODO: For now disable verification
            $otpController = new OTPVerificationController();
            $otpController->send_code($user);
        }
        $user->save();
    }
    public function resendCode(Request $request)
    {
        $user = User::where('id', $request->user_id)->first();
        $user->verification_code = rand(100000, 999999);

        if ($request->verify_by == 'email') {
            $user->notify(new AppEmailVerificationNotification());
        } else {
            $otpController = new OTPVerificationController();
            $otpController->send_code($user);
        }

        $user->save();

        return response()->json([
            'result' => true,
            'message' => translate('Verification code is sent again'),
        ], 200);
    }

    public function confirmCode(Request $request)
    {
        $user = User::where('id', $request->user_id)->first();

        if ($user->verification_code == $request->verification_code) {
            $user->email_verified_at = date('Y-m-d H:i:s');
            $user->verification_code = null;
            $user->save();
            // return response()->json([
            //     'result' => true,
            //     'message' => translate('Your account is now verified.Please login'),
            // ], 200);
            if($user->referred_by){
                $this->referralUserAddBalance($user->referred_by,$user->id);
            }
            return $this->loginSuccess($user);
        } else {
            return response()->json([
                'result' => false,
                'message' => translate('Code does not match, you can request for resending the code'),
            ], 200);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            // 'phone' => 'required|string',
            'password' => 'required|string',
            'remember_me' => 'boolean'
        ]);

        $delivery_boy_condition = $request->has('user_type') && $request->user_type == 'delivery_boy';
        $seller_condition = $request->has('user_type') && $request->user_type == 'seller';
        $affiliate_condition = $request->has('user_type') && $request->user_type == 'affiliate';
        // $customer_condition = $request->has('user_type') && $request->user_type == 'customer';
        $user = '';
        if ($delivery_boy_condition) {
            $user = User::where('user_type', 'delivery_boy')
                ->where('phone', $request->email)
                ->first();
        } elseif ($seller_condition) {
            $user = User::where('user_type', 'seller')
                ->where('phone', $request->email)
                ->first();
        } elseif ($affiliate_condition) {
            $user = User::where('user_type', 'affiliate')
                ->where('phone', $request->email)
                ->first();
        } else {
            $user = User::where('user_type', 'customer')
                ->where('phone', $request->email)
                ->first();
        }

        // if (!$delivery_boy_condition) {
        // if (!$delivery_boy_condition && !$seller_condition) {
        //     if (\App\Utility\PayhereUtility::create_wallet_reference($request->identity_matrix) == false) {
        //         return response()->json(['result' => false, 'message' => 'Identity matrix error', 'user' => null], 401);
        //     }
        // }

        if ($user != null) {
            if(!$user->banned){
                if (Hash::check($request->password, $user->password)) {

                    if ($user->email_verified_at == null) {
                        $this->sendCode($request->login_by,$user);
                        return response()->json(['result' => false, 'message' => translate('Please verify your account'), 'user' => $this->userData($user), 'isVerify'=>false], 401);
                    }
                    if($user->referred_by){
                        $this->referralUserAddBalance($user->referred_by,$user->id);
                    }
                    return $this->loginSuccess($user);
                }
                else {
                    return response()->json(['result' => false, 'message' => translate('Invalid login credentials'), 'user' => null], 401);
                }
            }
            else{
                return response()->json(['result' => false, 'message' => translate('User is banned'), 'user' => null], 401);
            }
        }
        else {
            return response()->json(['result' => false, 'message' => translate('User not found'), 'user' => null], 401);
        }

    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {

        $user = request()->user();
        $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();

        return response()->json([
            'result' => true,
            'message' => translate('Successfully logged out')
        ]);
    }

    public function socialLogin(Request $request)
    {
        if (!$request->provider) {
            return response()->json([
                'result' => false,
                'message' => translate('User not found'),
                'user' => null
            ]);
        }

        switch ($request->social_provider) {
            case 'facebook':
                $social_user = Socialite::driver('facebook')->fields([
                    'name',
                    'first_name',
                    'last_name',
                    'email'
                ]);
                break;
            case 'google':
                $social_user = Socialite::driver('google')
                    ->scopes(['profile', 'email']);
                break;
            case 'twitter':
                $social_user = Socialite::driver('twitter');
                break;
            case 'apple':
                $social_user = Socialite::driver('sign-in-with-apple')
                    ->scopes(['name', 'email']);
                break;
            default:
                $social_user = null;
        }
        if ($social_user == null) {
            return response()->json(['result' => false, 'message' => translate('No social provider matches'), 'user' => null]);
        }

        if ($request->social_provider == 'twitter') {
            $social_user_details = $social_user->userFromTokenAndSecret($request->access_token, $request->secret_token);
        } else {
            $social_user_details = $social_user->userFromToken($request->access_token);
        }

        if ($social_user_details == null) {
            return response()->json(['result' => false, 'message' => translate('No social account matches'), 'user' => null]);
        }

        $existingUserByProviderId = User::where('provider_id', $request->provider)->first();

        if ($existingUserByProviderId) {
            $existingUserByProviderId->access_token = $social_user_details->token;
            if ($request->social_provider == 'apple') {
                $existingUserByProviderId->refresh_token = $social_user_details->refreshToken;
                if (!isset($social_user->user['is_private_email'])) {
                    $existingUserByProviderId->email = $social_user_details->email;
                }
            }
            $existingUserByProviderId->save();
            return $this->loginSuccess($existingUserByProviderId);
        } else {
            $existing_or_new_user = User::firstOrNew(
                [['email', '!=', null], 'email' => $social_user_details->email]
            );

            $existing_or_new_user->user_type = 'customer';
            $existing_or_new_user->provider_id = $social_user_details->id;
            $existing_or_new_user->provider = $request->social_provider;
            if (!$existing_or_new_user->exists) {
                if ($request->social_provider == 'apple') {
                    if($request->name) {
                        $existing_or_new_user->name = $request->name;
                    } else {
                        $existing_or_new_user->name = 'Apple User';
                    }

                } else {
                    $existing_or_new_user->name = $social_user_details->name;
                }
                $existing_or_new_user->email = $social_user_details->email;
                $existing_or_new_user->email_verified_at = date('Y-m-d H:m:s');
            }

            $existing_or_new_user->save();

            return $this->loginSuccess($existing_or_new_user);
        }
    }

    protected function easyregistry(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'phone' => "required|unique:users,phone"
        ]);


        if ($validator->fails()) {
          $response['message'] = $validator->messages();
          $response['success'] = false;
          $response['status'] = 403;
          $response['data'] = [];
        } else {

            $user = new User;
            $user->name = "";
            $user->phone = $request->phone;
            $user->country_id  = "";
            $user->state_id = "";
            $user->city_id= "";
            $user->branch_id= "";
            $user->address = "";
            $user->user_type = 'customer';
            if (addon_is_activated('otp_system')){
                $user->verification_code = rand(100000, 999999);
            }
            $user->save();

        if (addon_is_activated('otp_system')){
            $otpController = new OTPVerificationController;
            $otpController->send_code($user);
        }

        if(session('temp_user_id') != null){
            Cart::where('temp_user_id', session('temp_user_id'))
                    ->update([
                        'user_id' => $user->id,
                        'temp_user_id' => null
            ]);

            Session::forget('temp_user_id');
        }

            $response['message'] = 'We are send a verification code. Please check your phone';
            $response['success'] = true;
            $response['status'] = 200;
            $response['data'] = ["phone" => $user->phone];
        }


        return response()->json($response);
    }

    function easyotpregistration(Request $request){
        $validator = Validator::make($request->all(),[
            'phone' => "required",
            'otp' => "required",
            'device_token' => "required",
        ]);

        if ($validator->fails()) {
          $response['message'] = $validator->messages();
          $response['success'] = false;
          $response['status'] = 403;
          $response['data'] = [];
        } else {
            $user = User::where('user_type','customer')->where('phone',$request->phone)->where('verification_code', $request->otp)->first();
            if($user){
               $user->email_verified_at = now();
               $user->verification_code = "";
               $user->device_id = $request->device_token;
               $user->save();

               $token = $user->createToken('API Token')->plainTextToken;

               $response = [
                   'result' => true,
                   'message' => translate('Successfully logged in'),
                   'access_token' => $token,
                   'user' => $this->userData($user)
               ];

            }else{
                $response['message'] = "Wrong Otp";
                $response['success'] = false;
                $response['status'] = 404;
                $response['data'] = [];
            }
        }


        return response()->json($response);
    }

    protected function userData($user)
    {
        $check = Branch::first();

        if($user->branch_id == 0){
        $branch =  Branch::find($check->id);
        }else{
        $branch =  Branch::find($user->branch_id);
        }

        if(empty($branch)){
            return response()->json(['result' => false, 'message' => translate('Branch, not found'), 'user' => null], 401);
        }

        return [
                'id' => $user->id,
                'type' => $user->user_type,
                'name' => $user->name,
                'email' => $user->email ?? "",
                'avatar' => $user->avatar ?? "",
                'avatar_original' => uploaded_asset($user->avatar_original),
                'phone' => $user->phone,
                'branch_name' => $branch->branch_name,
                'branch_id' => intval($branch->id ?? 0),
                'country_id' => intval($user->country_id ?? 0),
                'city_id' => intval($user->city_id ?? 0),
                'state_id' => intval($user->state_id ?? 0),
                'delivery_fee' => intval($branch->delivery_fee),
                'address' => $user->address,
                'postal_code' => $user->postal_code,
                'business_text'=> $branch->business_text,
                'branch_phone'=> $branch->user->phone ?? '',
                'branch_email'=> $branch->user->email ?? '',
                'branch_address'=> $branch->user->address ?? '',
                'branch_lat'=> $branch->latitude ?? '',
                'branch_lang'=> $branch->longitude ?? '',
        ];
    }

    protected function loginSuccess($user)
    {
        $token = $user->createToken('API Token')->plainTextToken;
        return response()->json([
            'result' => true,
            'message' => translate('Successfully logged in'),
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => null,
            'user' => $this->userData($user)
        ]);
    }


    protected function easylogin(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'phone' => "required",
            'device_token' => "required",
        ]);

        if ($validator->fails()) {
          $response['message'] = $validator->messages();
          $response['success'] = false;
          $response['status'] = 403;
          $response['data'] = [];
        } else {

          $phone = User::where('phone',$request->phone)->first();

          if($phone){
              $user = User::where('phone',$request->phone)->where('device_id',$request->device_token)->first();
             if($user){
                $token = $user->createToken('API Token')->plainTextToken;
                $response = [
                    'status' => 0,
                    'message' => translate('Successfully logged in'),
                    'access_token' => $token,
                    'user' => $this->userData($user)

                ];
             }else{

               User::where('phone',$request->phone)->update(['verification_code' => rand(100000, 999999)]);
               $phone = User::where('phone',$request->phone)->first();

               if (addon_is_activated('otp_system')){
                   $otpController = new OTPVerificationController;
                   $otpController->send_code($phone);
               }

                $response['message'] = 'We are send a verification code. Please check your phone';
                $response['success'] = false;
                $response['status'] = 1;
                $response['data'] = ["phone" => $phone->phone];
             }
          }else{
            $response['message'] = "User Invalid";
            $response['success'] = false;
            $response['status'] = 2;
            $response['data'] = [];
          }


        }
        return response()->json($response);
    }


    public function account_deletion()
    {
        if (auth()->user()) {
            Cart::where('user_id', auth()->user()->id)->delete();
        }

        // if (auth()->user()->provider && auth()->user()->provider != 'apple') {
        //     $social_revoke =  new SocialRevoke;
        //     $revoke_output = $social_revoke->apply(auth()->user()->provider);

        //     if ($revoke_output) {
        //     }
        // }

        $auth_user = auth()->user();
        $auth_user->tokens()->where('id', $auth_user->currentAccessToken()->id)->delete();
        $auth_user->customer_products()->delete();

        User::destroy(auth()->user()->id);

        return response()->json([
            "result" => true,
            "message" => translate('Your account deletion successfully done')
        ]);
    }

    function createShop($request,$user){
        if (Shop::where('user_id', $user->id)->first() == null) {
            $shop = new Shop;
            $shop->user_id = $user->id;
            $shop->branch_id = $request->branch_id;
            $shop->name = $request->shop_name;
            $shop->phone = $request->email_or_phone;
            $shop->address = $request->address;
            $shop->slug = preg_replace('/\s+/', '-', $request->shop_name);

            if ($shop->save()) {
                if (BusinessSetting::where('type', 'email_verification')->first()->value != 1) {
                    $user->email_verified_at = date('Y-m-d H:m:s');
                    $user->save();
                } else {
                    $user->notify(new EmailVerificationNotification());
                }
                return response()->json([
                    'result' => true,
                    'message' => translate('Your Shop has been created successfully!'),
                    'user_id' => $user->id
                ], 201);

            }
        }
    }

    public function createDefaultShippingAddress($request,$user_id)
    {
        $address = new Address;
        $address->user_id = $user_id;
        $address->address = $request->address;
        $address->country_id = $request->country_id;
        $address->state_id = $request->state_id;
        $address->city_id = $request->city_id;
        $address->phone = $request->email_or_phone; // TODO: phone number come from app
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

            $affiliate_log = new AffiliateLog;
            $affiliate_log->branch_id = $user->branch_id;
            $affiliate_log->user_id = $user->id;
            $affiliate_log->referred_by_user = $referred_by_user->id;
            $affiliate_log->amount = $affiliate_user->referral_profit;
            $affiliate_log->affiliate_type = "referral_user";
            $affiliate_log->status = 0;
            $affiliate_log->save();
        }
    }

    public function referralUserAddBalance($referred_by,$user_id){
        $affiliate_user = AffiliateUser::where('user_id', $referred_by)->first();
        $affiliate_log = AffiliateLog::where('user_id',$user_id)->where('referred_by_user',$referred_by)->first();
        if($affiliate_log && $affiliate_log->status==0){
            $affiliate_user->balance = $affiliate_user->balance+$affiliate_user->referral_profit;
            $affiliate_user->save();

            $affiliate_log->status = 1;
            $affiliate_log->save();
            $incomeExpenditure = new IncomeExpenditureController;
            $incomeExpenditure->affiliateIncomeAndExpenditure($affiliate_log);
        }
    }
}
