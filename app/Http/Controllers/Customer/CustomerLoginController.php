<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerLogin;
use Illuminate\Support\Facades\Auth;
use Mpdf\Otl;

class CustomerLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('customer.auth.login');
    }

    public function requestOtp(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|digits:11',
        ]);

        $otp = rand(1000, 9999);

        $message = "Showdagor:
Dear, $request->name Your OTP verification code is $otp.
Please enter this code to complete your verification.
Do not share this code with anyone.";

$customer = CustomerLogin::updateOrCreate(
    ['phone' => $request->phone],
    [
        'name' => $request->name,
        'otp' => $otp,
        'otp_expires_at' => now()->addMinutes(5),
    ],
    ['type']
    );
    sendSms($request->phone , $message);

        \Log::info("OTP sent to {$customer->phone}: $otp");

        return view('customer.auth.otp', ['phone' => $customer->phone]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:11',
            'otp' => 'required|digits:4',
        ]);

        $customer = CustomerLogin::where('phone', $request->phone)
            ->where('otp', $request->otp)
            ->where('otp_expires_at', '>=', now())
            ->first();

        if (!$customer) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP']);
        }

        Auth::guard('customerlogin')->login($customer, true);
        $customer->update(['otp' => null, 'otp_expires_at' => null]);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::guard('customerlogin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('customer.login');
    }

}
