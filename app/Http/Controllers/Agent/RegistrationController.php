<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\District;
use App\Models\User;
use App\Notifications\EmailVerificationNotification;
use Auth;
use Hash;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function register(Request  $request)
    {
        $districts  = District::get();
        $staffs  = User::where('user_type', 'staff')->get();
        return view('auth.boxed.agent_registration', compact('districts', 'staffs'));
    }

    public function login(Request  $request)
    {

        return view('auth.boxed.agent_login');
    }

    public function store(Request $request)
    {
        // Validate the incoming request data
        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     'email' => 'required|email|unique:users,email',
        //     'phone' => 'required|string|unique:users,phone',
        //     'password' => 'required|string|min:8|confirmed',
        //     'Mother_name' => 'nullable|string|max:255', // Optional field
        //     'Father_name' => 'nullable|string|max:255', // Optional field
        //     'Date_of_birth' => 'nullable|date', // Optional date
        //     'company_address' => 'nullable|string|max:255',
        //     'company_name' => 'nullable|string|max:255',
        //     'district_id' => 'nullable|exists:districts,id', // Assuming these are valid foreign keys
        //     'zila_id' => 'nullable|exists:zilas,id',
        //     'thana_id' => 'nullable|exists:thanas,id',
        //     'ref_stafid_id' => 'nullable|exists:staff,id',
        //     'company_owner_phone' => 'nullable|string|max:255',
        //     'business_type' => 'nullable|string|max:255',
        //     'company_banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        //     'company_owner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        //     'nid_image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        //     'Trade_license' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        //     'Tin_certificate' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        // ]);

        // Create a new user (agent)
        $user = new User();
        $user->name = $request->name;
        $user->Mother_name = $request->Mother_name;
        $user->Father_name = $request->Father_name;
        $user->Date_of_birth = $request->Date_of_birth;
        $user->company_address = $request->company_address;
        $user->company_name = $request->company_name;

        $user->district_id = $request->district_id;
        $user->zila_id = $request->zila_id;
        $user->thana_id = $request->thana_id;
        $user->ref_stafid_id = $request->ref_stafid_id;

        $user->unique_id = 'AGENT.' . rand(111111, 999999);
        $user->company_owner_phone = $request->company_owner_phone;
        $user->business_type = $request->business_type;

        // Handle image uploads if they exist
        $user->company_banner_image = $request->hasFile('company_banner_image') ? imageupload($request, 'company_banner_image') : null;
        $user->company_owner_image = $request->hasFile('company_owner_image') ? imageupload($request, 'company_owner_image') : null;
        $user->nid_image = $request->hasFile('nid_image') ? imageupload($request, 'nid_image') : null;
        $user->Trade_license = $request->hasFile('Trade_license') ? imageupload($request, 'Trade_license') : null;
        $user->Tin_certificate = $request->hasFile('Tin_certificate') ? imageupload($request, 'Tin_certificate') : null;

        $user->email = $request->email;
        $user->user_type = 'agent';
        $user->phone = $request->phone;
        $user->password = Hash::make($request->password);

        // Handle distributor_id assignment based on user role
        if (auth()->user()->user_type === 'admin') {
            $user->distributor_id = $request->distributor_id;
        } elseif (auth()->user()->user_type === 'Distributor') {
            $user->distributor_id = auth()->user()->id;
        } elseif (auth('employee')->check()) {
            $user->distributor_id = auth('employee')->user()->distributor_id;
        }

        // Set the user status based on admin or not
        $user->status = (Auth::check() && Auth::user()->user_type == 'admin') ? 1 : 0;

        $user->save();

        if (BusinessSetting::where('type', 'email_verification')->first()->value == 0) {
            $user->email_verified_at = now();
            $user->save();
        } else {
            // Send verification email if it's required
            try {
                $user->notify(new EmailVerificationNotification());
            } catch (\Throwable $th) {
                // If email sending fails, delete the user and show error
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
