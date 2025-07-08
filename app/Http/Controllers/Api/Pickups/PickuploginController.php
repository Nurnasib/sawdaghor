<?php

namespace App\Http\Controllers\Api\Pickups;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;

class PickuploginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->user_type == 'staff') {
                $token = $user->createToken('API Token')->plainTextToken;

                return response()->json([
                    'message' => 'Login successful.',
                    'token' => $token,
                    'user' => $user,
                    'pickup_id' => $user->staff->pickup_id ?? 0,
                ], 200);
            } else {
                return response()->json(['message' => 'Unauthorized, not a staff member.'], 403);
            }
        }

        return response()->json(['message' => 'Invalid credentials.'], 401);
    }


}
