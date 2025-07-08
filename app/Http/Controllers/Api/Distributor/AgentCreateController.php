<?php

namespace App\Http\Controllers\Api\Distributor;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\User;
use App\Notifications\EmailVerificationNotification;
use Auth;
use Hash;
use Illuminate\Http\Request;

class AgentCreateController extends Controller
{

    public function getAgentsByDistributor($id)
    {
        // Fetch the agents based on distributor ID
        $agents = User::where('user_type', 'agent')
                      ->where('distributor_id', $id)
                      ->get();

        return response()->json([
            'status' => 'success',
            'agents' => $agents
        ]);
    }
    public function store(Request $request,$distributor_id)
{
    try {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
            'Mother_name' => 'nullable|string|max:255',
            'Father_name' => 'nullable|string|max:255',
            'Date_of_birth' => 'nullable|date',


        ]);
        $user = new User();
        $user->name = $validatedData['name'];
        $user->Mother_name = $validatedData['Mother_name'] ?? null;
        $user->Father_name = $validatedData['Father_name'] ?? null;
        $user->Date_of_birth = $validatedData['Date_of_birth'] ?? null;
        $user->unique_id = 'AGENT.' . rand(111111, 999999);
        $user->email = $validatedData['email'];
        $user->user_type = 'agent';
        $user->phone = $validatedData['phone'];
        $user->password = Hash::make($validatedData['password']);
        $user->distributor_id = $distributor_id;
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
                // If email sending fails, delete the user and return error response
                $user->delete();
                return response()->json([
                    'success' => false,
                    'message' => 'Agent registration failed. Email verification could not be sent.',
                ], 500);
            }
        }

        return response()->json([
            'success' => true,
            'message' => $user->status == 1
                ? 'Agent created successfully.'
                : 'Registration successful. Please contact admin for approval.',
            'data' => $user,
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred during agent registration.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

}
