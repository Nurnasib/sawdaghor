<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\District;
use App\Models\Thana;
use App\Models\User;
use App\Models\Zila;
use App\Notifications\EmailVerificationNotification;
use Auth;
use Hash;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function register(Request  $request)
    {
        $districts  = District::get();
        return view('auth.boxed.Distributor_registration', compact('districts'));
    }

    public function getZilas(Request $request)
    {
        $zilas = Zila::where('districts_id', $request->district_id)->get();
        return response()->json(['zilas' => $zilas]);
    }

    public function getThanas(Request $request)
    {
        $thanas = Thana::where('zila_id', $request->zila_id)->get();
        return response()->json(['thanas' => $thanas]);
    }

    public function login(Request  $request)
    {

        return view('auth.boxed.Distributor_login');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create a new user
        $user = new User();
        $user->name = $request->name;
        $user->Date_of_birth = $request->Date_of_birth;
        $user->email = $request->email;
        $user->unique_id = 'Distrubutor'.rand(111111,999999);
        $user->phone = $request->phone;
        $user->distributor_type = $request->distributor_type;
        $user->district_id = $request->district_id;
        $user->zila_id = $request->zila_id;
        $user->thana_id = $request->thana_id;
        $user->company_name = $request->company_name;
        $user->company_address = $request->company_address;
        $user->phone = $request->compnay_phone;
        $user->business_type = $request->business_type;
        $user->password = Hash::make($request->password);

        // Handle file uploads
        if ($request->hasFile('Trade_license')) {
            $file = $request->file('Trade_license');
            $fileName = 'trade_license_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/attachments/' . $fileName;
            $file->move(public_path('/uploads/attachments/'), $fileName);
            $user->Trade_license = $filePath;
        }

        if ($request->hasFile('Tin_certificate')) {
            $file = $request->file('Tin_certificate');
            $fileName = 'tin_certificate_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/attachments/' . $fileName;
            $file->move(public_path('/uploads/attachments/'), $fileName);
            $user->Tin_certificate = $filePath;
        }

        // Handle file upload for banner_image
        if ($request->hasFile('company_banner')) {
            $file = $request->file('company_banner');
            $fileName = 'company_banner' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/attachments/' . $fileName;
            $file->move(public_path('/uploads/attachments/'), $fileName);
            $user->company_banner_image = $filePath;
        }

        // Handle file upload for owner_image
        if ($request->hasFile('owner_image')) {
            $file = $request->file('owner_image');
            $fileName = 'owner_image_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/attachments/' . $fileName;
            $file->move(public_path('/uploads/attachments/'), $fileName);
            $user->company_owner_image = $filePath;
        }

        // Handle file upload for nid_image
        if ($request->hasFile('nid')) {
            $file = $request->file('nid');
            $fileName = 'nid' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/attachments/' . $fileName;
            $file->move(public_path('/uploads/attachments/'), $fileName);
            $user->nid_image = $filePath;
        }

        // Set status based on the authenticated user
        if (Auth::check() && Auth::user()->user_type == 'admin') {
            $user->status = 1; // Active if admin
        } else {
            $user->status = 0; // Inactive by default
        }

        $user->user_type = "Distributor";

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
                flash(translate('Distributor registration failed. Please try again later.'))->error();
                return back();
            }
        }

        // Redirect based on the status
        if ($user->status == 1) {
            flash(translate('Distributor created successfully.'))->success();
            return redirect()->back();
        } else {
            flash(translate('Registration for Distributor successful. Please contact the admin for approval.'))->success();
            return redirect()->route('home');
        }
    }
}
