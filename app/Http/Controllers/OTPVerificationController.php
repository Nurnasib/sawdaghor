<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Auth\Events\PasswordReset;
use Auth;
use Nexmo;
use App\Models\OtpConfiguration;
use App\Models\User;
use App\Models\Branch;
use App\Models\AffiliateUser;
use App\Models\AffiliateLog;
use App\Utility\SmsUtility;
use Twilio\Rest\Client;
use App\Http\Controllers\IncomeExpenditureController;
use Illuminate\Support\Facades\Log;

use Hash;

class OTPVerificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function verification(Request $request){
        if (Auth::check() && Auth::user()->email_verified_at == null) {
            return view('otp_systems.frontend.user_verification');
        }
        else {
            flash('You have already verified your number')->warning();
            return redirect()->route('home');
        }
    }


    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function verify_phone(Request $request){
        $user = Auth::user();
        if ($user->verification_code == $request->verification_code) {
            $user->email_verified_at = date('Y-m-d h:m:s');
            $user->save();

            if($user->referred_by){
                $this->referralUserAddBalance($user->referred_by,$user->id);
            }
            
            flash('Your phone number has been verified successfully')->success();
            // return redirect()->route('home');
             return redirect()->route('frontSellerCatPage');
        }
        else{
            flash('Invalid Code')->error();
            return back();
        }

      
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function resend_verificcation_code(Request $request){
        $user = Auth::user();
        $user->verification_code = rand(100000,999999);
        $user->save();

        //  dd(method_exists(SmsUtility::class, 'phone_number_verification'));
        
        SmsUtility::phone_number_verification($user);
     

        return back();
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function reset_password_with_code(Request $request)
    {
        $phone = "+{$request['country_code']}{$request['phone']}";

        if (($user = User::where('phone', $phone)->where('verification_code', $request->code)->first()) != null) {
            if ($request->password == $request->password_confirmation) {
                $user->password = Hash::make($request->password);
                $user->email_verified_at = date('Y-m-d h:m:s');
                $user->save();
                event(new PasswordReset($user));
                auth()->login($user, true);

                if (auth()->user()->user_type == 'admin' || auth()->user()->user_type == 'staff') {
                    flash("Password has been reset successfully")->success();
                    return redirect()->route('admin.dashboard');
                }
                flash("Password has been reset successfully")->success();
                return redirect()->route('home');
            } else {
                flash("Password and confirm password didn't match")->warning();
                return view('otp_systems.frontend.auth.passwords.reset_with_phone');
            }
        } else {
            flash("Verification code mismatch")->error();
            return view('otp_systems.frontend.auth.passwords.reset_with_phone');
        }
    }


    /**
     * @param  User $user
     * @return void
     */

    public function send_code($user){
        SmsUtility::phone_number_verification($user);
    }

    /**
     * @param  Order $order
     * @return void
     */
    public function send_order_code($order){
        $phone = json_decode($order->shipping_address)->phone;
        if($phone != null){
            SmsUtility::order_placement($phone, $order);
        }
    }

    /**
     * @param  Order $order
     * @return void
     */
    public function send_delivery_status($order){
        $phone = json_decode($order->shipping_address)->phone;
        if($phone != null && $order->delivery_status === 'picked_up'){
            SmsUtility::delivery_status_change($phone, $order);
        }
    }

    /**
     * @param  Order $order
     * @return void
     */
    public function send_payment_status($order){
        $phone = json_decode($order->shipping_address)->phone;
        if($phone != null){
            SmsUtility::payment_status_change($phone, $order);
        }
    }

    /**
     * @param  Order $order
     * @return void
     */
    public function send_order_sms_to_branch($order){
        $branch = Branch::find($order->branch_id);
        // dd($branch->user);
        $phone = $branch->user->phone;
        if($phone != null){
            SmsUtility::order_placement_for_branch($phone, $order);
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
