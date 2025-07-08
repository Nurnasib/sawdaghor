<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EasyOrder;
use Illuminate\Http\Request;

class EasyorderstoreController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string',
        ]);

        $easyorder = new EasyOrder();
        $easyorder->name = $request->name;
        $easyorder->email = $request->email;
        $easyorder->phone = $request->phone;
        $easyorder->message = $request->message;
        $easyorder->save();

        return response()->json([
            'success' => true,
            'message' => 'Easy Order completed. Our team will contact you as soon as possible.',
            'order_id' => $easyorder->id
        ], 201);
    }

    public function banner(Request $request)
    {
        $imageUrl = static_asset('WhatsApp.jpg');

        return response()->json([
            'success' => true,
            'image_url' => $imageUrl
        ]);
    }


}
