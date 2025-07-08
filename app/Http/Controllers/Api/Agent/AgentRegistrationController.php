<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\User;
use App\Notifications\EmailVerificationNotification;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Validator;

class AgentRegistrationController extends Controller
{
    public function login(Request $request)
    {


        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('API Token')->plainTextToken;

            return response()->json([
                'message' => 'Login successful.',
                'token' => $token,
                'user' => $user,
            ], 200);
        }

        return response()->json(['message' => 'Invalid credentials.'], 401);
    }
    public function store(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'Date_of_birth' => 'required|date',
            'company_address' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'district_id' => 'required|integer',
            'zila_id' => 'required|integer',
            'thana_id' => 'required|integer',
            'ref_stafid_id' => 'nullable|integer',
            'company_owner_phone' => 'required|string|max:15',
            'business_type' => 'required|string|max:255',
            'company_banner_image' => 'nullable|file|mimes:jpg,jpeg,png',
            'company_owner_image' => 'nullable|file|mimes:jpg,jpeg,png',
            'nid_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'Trade_license' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'Tin_certificate' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:15|unique:users,phone',
            'password' => 'required|string|min:6',
            'distributor_id' => 'nullable|integer',
        ]);

        // If validation fails, return error response
        if ($validator->fails()) {
            return response()->json([

                'errors' => $validator->errors(),
            ], 422);
        }

        // Create a new user
        $user = new User();
        $user->name = $request->name;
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

        // Handle file uploads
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

        // Set user status based on authentication
        $user->status = Auth::check() && Auth::user()->user_type == 'admin' ? 1 : 0;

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
                return response()->json(['error' => 'Agent registration failed. Please try again later.'], 500);
            }
        }

        // Generate a token for the user
        $token = $user->createToken('API Token')->plainTextToken;

        // Success message
        if ($user->status == 1) {
            return response()->json([
                'message' => 'Agent created successfully.',
                'data' => $user,
                'token' => $token,
            ], 201);
        } else {
            return response()->json([
                'message' => 'Registration for Agent successful. Please contact the admin for approval.',
                'data' => $user,
                'token' => $token,
            ], 201);
        }
    }


    public function distributorlist()
    {
        $Distributors = User::where('user_type', 'Distributor')->get();

        foreach ($Distributors as $Distributor) {

            $all[] = [

                'Id' => $Distributor->id,
                'Distributor Name' => $Distributor->name,
            ];
        };
        return response()->json($all);
    }
    public function stafflist()
    {
        $staffs  = User::where('user_type', 'staff')->get();

        foreach ($staffs  as $Distributor) {

            $all[] = [

                'Id' => $Distributor->id,
                'Distributor Name' => $Distributor->name,
            ];
        };
        return response()->json($all);
    }
}
