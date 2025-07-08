<?php

namespace App\Http\Controllers\Api\Distributor;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\Employee;
use App\Models\User;
use App\Notifications\EmailVerificationNotification;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Validator;

class DistributorRegistrationController extends Controller
{
    public function store(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'Date_of_birth' => 'required|date',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:15',
            'distributor_type' => 'required|string',
            'district_id' => 'required|integer',
            'zila_id' => 'required|integer',
            'thana_id' => 'required|integer',
            'company_name' => 'required|string|max:255',
            'company_address' => 'required|string',
            'company_owner_phone' => 'required|string|max:15',
            'business_type' => 'required|string',
            'password' => 'required|string|min:6',
            'Trade_license' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'Tin_certificate' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'company_banner' => 'nullable|file|mimes:jpg,jpeg,png',
            'owner_image' => 'nullable|file|mimes:jpg,jpeg,png',
            'nid' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
        ]);

        // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
              
                'errors' => $validator->errors(),
            ], 422);
        }

        // Create a new user
        $user = new User();
        $user->name = $request->name;
        $user->Date_of_birth = $request->Date_of_birth;
        $user->email = $request->email;
        $user->unique_id = 'Distributor' . rand(111111, 999999);
        $user->phone = $request->phone;
        $user->distributor_type = $request->distributor_type;
        $user->district_id = $request->district_id;
        $user->zila_id = $request->zila_id;
        $user->thana_id = $request->thana_id;
        $user->company_name = $request->company_name;
        $user->company_address = $request->company_address;
        $user->company_owner_phone = $request->company_owner_phone;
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

        if ($request->hasFile('company_banner')) {
            $file = $request->file('company_banner');
            $fileName = 'company_banner_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/attachments/' . $fileName;
            $file->move(public_path('/uploads/attachments/'), $fileName);
            $user->company_banner_image = $filePath;
        }

        if ($request->hasFile('owner_image')) {
            $file = $request->file('owner_image');
            $fileName = 'owner_image_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/attachments/' . $fileName;
            $file->move(public_path('/uploads/attachments/'), $fileName);
            $user->company_owner_image = $filePath;
        }

        if ($request->hasFile('nid')) {
            $file = $request->file('nid');
            $fileName = 'nid_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/attachments/' . $fileName;
            $file->move(public_path('/uploads/attachments/'), $fileName);
            $user->nid_image = $filePath;
        }

        // Set user status based on authentication
        $user->status = Auth::check() && Auth::user()->user_type == 'admin' ? 1 : 0;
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
                return response()->json(['message' => 'Distributor registration failed. Please try again later.'], 500);
            }
        }

        // Generate a token for the user
        $token = $user->createToken('API Token')->plainTextToken;

        // Return success message
        if ($user->status == 1) {
            return response()->json([
                'message' => 'Distributor created successfully.',
                'type' => $user->user_type,
                'distributor_type' => $user->distributor_type,
                'token' => $token
            ], 201);
        } else {
            return response()->json([
                'status' => true,
                'message' => 'Registration for Distributor successful. Please contact the admin for approval.',
                'token' => $token,
                'data' => $user,
            ], 201);
        }
    }



    public function login(Request $request)
    {
        // Validate the incoming login data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Check if the email exists in the 'employee' guard
        $employeeExists = Employee::where('email', $request->email)->exists();

        if ($employeeExists) {
            // Attempt login using 'employee' guard
            if (Auth::guard('employee')->attempt([
                'email' => $request->email,
                'password' => $request->password,
            ])) {
                $employee = Auth::guard('employee')->user();
                $token = $employee->createToken('Employee API Token')->plainTextToken;

                return response()->json([
                    'message' => 'Employee login successful.',
                    'token' => $token,
                    'user' => $employee,
                ], 200);
            }

            return response()->json(['message' => 'Invalid employee credentials.'], 401);
        }

        // If not an employee, check for the default user
        $userExists = User::where('email', $request->email)->exists();

        if ($userExists) {
            // Attempt login using the default guard
            if (Auth::attempt($request->only('email', 'password'))) {
                $user = Auth::user();
                $token = $user->createToken('User API Token')->plainTextToken;

                return response()->json([
                    'message' => 'User login successful.',
                    'token' => $token,
                    'user' => $user,
                ], 200);
            }

            return response()->json(['message' => 'Invalid user credentials.'], 401);
        }

        // If email matches neither, return an error
        return response()->json(['message' => 'No account found with this email.'], 404);
    }
}
