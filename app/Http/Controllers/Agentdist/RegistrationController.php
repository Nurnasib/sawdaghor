<?php

namespace App\Http\Controllers\Agentdist;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\User;
use App\Notifications\EmailVerificationNotification;
use Auth;
use Hash;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function register(Request  $request)
    {

        return view('auth.boxed.agent_registration');

    }
    public function login(Request  $request)
    {

        return view('auth.boxed.agent_login');
    }

    public function store(Request $request)
    {
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create a new user (agent)
        $user = new User();
        $user->name = $request->name;
        $user->Mother_name = $request->Mother_name;
        $user->Father_name = $request->Father_name;
        $user->Date_of_birth = $request->Date_of_birth;
        $user->company_address = $request->company_address;
        $user->company_name = $request->company_name;
        $user->company_owner_phone = $request->company_owner_phone;
        $user->business_type = $request->business_type;
        $user->company_banner_image = imageupload($request, 'company_banner_image');
        $user->company_owner_image = imageupload($request, 'company_owner_image');
        $user->nid_image = imageupload($request, 'nid_image');
        $user->Trade_license = imageupload($request, 'Trade_license');
        $user->Tin_certificate = imageupload($request, 'Tin_certificate');

        $user->email = $request->email;
        $user->user_type = "agent";
        $user->phone = $request->phone;
        $user->password = Hash::make($request->password);
        $user->distributor_id = $request->distributor_id;

        if (Auth::check() && Auth::user()->user_type == 'admin') {
            $user->status = 1;
        } else {
            $user->status = false;
        }

        $user->save();

        // Handle email verification
        if (BusinessSetting::where('type', 'email_verification')->first()->value == 0) {
            $user->email_verified_at = now();
            $user->save();
        } else {
            try {
                $user->notify(new EmailVerificationNotification());
            } catch (\Throwable $th) {
                $user->delete();
                flash(translate('Agent registration failed. Please try again later.'))->error();
                return back();
            }
        }

        // Success message
        if ($user->status == 1) {
            flash(translate('Agent created successfully.'))->success();
            return redirect()->back();
        } else {
            flash(translate('Registration for Agent successful. Please contact the admin for approval.'))->success();
            return redirect()->route('home');
        }
    }


}
