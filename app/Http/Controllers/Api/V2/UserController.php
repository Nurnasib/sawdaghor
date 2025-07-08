<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Resources\V2\NotificationCollection;
use App\Http\Resources\V2\UserCollection;
use App\Models\User;
use App\Models\Branch;
use Auth;
use Illuminate\Http\Request;

use Laravel\Sanctum\PersonalAccessToken;


class UserController extends Controller
{
    public function info($id)
    {
        return new UserCollection(User::where('id', auth()->user()->id)->get());
    }

    public function updateName(Request $request)
    {
        $user = User::findOrFail($request->user_id);
        $user->update([
            'name' => $request->name
        ]);
        return response()->json([
            'message' => translate('Profile information has been updated successfully')
        ]);
    }

    public function getUserInfoByAccessToken(Request $request)
    {

        $false_response = [
            'result' => false,
            'id' => 0,
            'name' => "",
            'email' => "",
            'avatar' => "",
            'avatar_original' => "",
            'phone' => ""
        ];


        $user_phone = $request->phone ?? '';
        $user_type = $request->user_type ?? '';
        
        if(!empty($user_phone) && !empty($user_type)){
            
            $user = User::where('user_type', $user_type)->where('phone', $user_phone)->first();
            $token = $user->createToken('API Token')->plainTextToken; // create new token
        }else{
            
            $token = PersonalAccessToken::findToken($request->access_token);
            if (!$token) {
                return response()->json($false_response);
            }
    
            $user = $token->tokenable;
        }

        if ($user == null) {
            return response()->json($false_response);
        }


        $branch =  Branch::find($user->branch_id);
        if(empty($branch)){
            return response()->json(['result' => false, 'message' => translate('Branch, not found'), 'user' => null], 401);
        }
        return response()->json([
            'result' => true,
            'access_token' => $token,
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar,
            'avatar_original' => uploaded_asset($user->avatar_original),
            'phone' => $user->phone,
            'branch_name' => $branch->branch_name,
            'branch_id' => intval($branch->id),
            'country_id' => intval($user->country_id),
            'city_id' => intval($user->city_id),
            'state_id' => intval($user->state_id),
            'delivery_fee' => intval($branch->delivery_fee),
            'address' => $user->address,
            'postal_code' => $user->postal_code,
            'business_text'=> $branch->business_text,
            'branch_phone'=> $branch->user->phone ?? '',
            'branch_email'=> $branch->user->email ?? '',
            'branch_address'=> $branch->user->address ?? '',
            'branch_lat'=> $branch->latitude ?? '',
            'branch_lang'=> $branch->longitude ?? '',
        ]);

    }
    
    public function getUserAddress(Request $request){
        $token = PersonalAccessToken::findToken($request->bearerToken());
        if (!$token) {
            return response()->json([
                'result' => false]);
        }

        $user = $token->tokenable;

        if ($user == null) {
            return response()->json([
                'result' => false]);

        }
        $user = User::whereHas('country')
        ->whereHas('state')
        ->whereHas('city')
        ->where('id',$user->id)
        ->first();
        return response()->json([
            'result' => true,
            'id' => $user->id,
            'name' => $user->name,
            'address' => $user->address,
            'country' =>  $user->country,
            'state' =>  $user->state,
            'city' => $user->city,
        ]);
    }

    public function getNotificationCount(){
        return response()->json([
            'result' => true,
            'total'=>Auth::user()->unreadNotifications()->count()
        ]);
    }

    public function getNotification()
    {
        $notification = Auth::user()->unreadNotifications()->paginate(10);
        return new NotificationCollection($notification);
    }

    function notificationAllRead(){
        Auth::user()->unreadNotifications->markAsRead();
        return response()->json([
            'result' => true,
            'message'=> 'Notification read successfully'
        ]);
    }
}
