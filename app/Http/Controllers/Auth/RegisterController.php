<?php

namespace App\Http\Controllers\Auth;

use App\Models\AffiliateLog;
use App\Models\AffiliateUser;
use App\Models\User;
use App\Models\Customer;
use App\Models\Cart;
use App\Models\BusinessSetting;
use App\OtpConfiguration;
use App\Http\Controllers\Controller;
use App\Http\Controllers\OTPVerificationController;
use App\Models\Address;
use App\Notifications\EmailVerificationNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Cookie;
use Session;
use Nexmo;
use Twilio\Rest\Client;
use App\Models\Country;
use App\Models\State;


class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'required',
            'branch_id' => 'required',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {

        $user = new User;
        $user->name = $data['name'];
        // $user->email = $data['email'];
        $user->phone = $data['phone'];
        $user->country_id  = $data['country_id'];
        $user->state_id = $data['state_id'];
        $user->city_id= $data['city_id'];
        $user->branch_id= $data['branch_id'];
        $user->address = $data['address'];
        $user->user_type = 'customer';
        $user->password = Hash::make($data['password']);
        // $user->email_verified_at = date('Y-m-d H:m:s');

        if (addon_is_activated('otp_system')){
            $user->verification_code = rand(100000, 999999);
        }
        $user->save();

        $this->createDefaultShippingAddress($data,$user->id); // create default shipping address for customer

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

        if($data['referral_code']){
            $this->referralUser($data['referral_code'],$user->id);
        }

        return $user;
    }

    public function register(Request $request)
    {
        // if (filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
        //     if(User::where('email', $request->email)->first() != null){
        //         flash(translate('Email or Phone already exists.'));
        //         return back();
        //     }
        // }
        if (User::where('user_type', 'customer')->where('phone', $request->phone)->first() != null) {
            flash(translate('Phone already exists.'));
            return back();
        }

        $this->validator($request->all())->validate();

        $user = $this->create($request->all());

        $this->guard()->login($user);

        if($user->email != null){
            if(BusinessSetting::where('type', 'email_verification')->first()->value != 1){
                $user->email_verified_at = date('Y-m-d H:m:s');
                $user->save();
                flash(translate('Registration successful.'))->success();
            }
            else {
                try {
                    $user->sendEmailVerificationNotification();
                    flash(translate('Registration successful. Please verify your email.'))->success();
                } catch (\Throwable $th) {
                    $user->delete();
                    flash(translate('Registration failed. Please try again later.'))->error();
                }
            }
        }

        return $this->registered($request, $user)
            ?: redirect($this->redirectPath());
    }


    protected function registered(Request $request, $user)
    {
        if ($user->email == null) {
            return redirect()->route('verification');
        }elseif(session('link') != null){
            return redirect(session('link'));
        }else {
            return redirect()->route('home');
        }
    }

    public function show(Request $request){

        $cities = State::query()->orderBy('status', 'desc')->paginate(15);
        return view('frontend.user_registration', compact('cities'));
    }

    public function referralUser($referral_code,$user_id){

        $referred_by_user = User::where('referral_code', $referral_code)->first();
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

    public function createDefaultShippingAddress($data,$user_id)
    {
        $address = new Address();
        $address->user_id = $user_id;
        $address->address = $data['address'];
        $address->country_id = $data["country_id"];
        $address->state_id = $data["state_id"];
        $address->city_id = $data["city_id"];
        $address->phone = $data["phone"]; // TODO: phone number come from app
        $address->set_default = 1;
        return $address->save();
    }

}
