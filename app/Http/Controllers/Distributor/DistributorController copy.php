<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DistributorOrder;
use App\Models\District;
use App\Models\Product;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    public function dashboard()
    {
        return view('backend.Distributor.dashboard');
    }

    public function status($status)
    {
        $orders = DistributorOrder::where('status', $status)->get();
        return view('backend.Distributor.orders_index', compact('orders'));
    }

   

    public function edit($id)
    {
        $user = User::find($id);

        if ($user) {
            return response()->json($user);
        }

        return response()->json(['message' => 'User not found'], 404);
    }

    // Update user information
    public function update(Request $request)
    {
        $agent = User::findOrFail($request->id);
        $agent->name = $request->name;
        $agent->email = $request->email;
        $agent->phone = $request->phone;
        $agent->mother_name = $request->mother_name;
        $agent->father_name = $request->father_name;
        $agent->date_of_birth = $request->dob;
        $agent->company_name = $request->compnay_name;
        $agent->company_address = $request->company_address;
        $agent->phone = $request->company_owner_phone;
        $agent->business_type = $request->business_type;
        $agent->company_banner_image = imageupload($request,'company_banner_image');
        $agent->company_owner_image = imageupload($request,'company_owner_image');
        $agent->nid_image = imageupload($request,'nid_image');


        if ($request->filled('password')) {
            $agent->password = bcrypt($request->password);
        }
        $agent->save();
        flash(translate('User Updated Succesfully'))->success();
        return redirect()->back();
    }

    public function distributor($id)
    {
        // Check if the user is authenticated via the default auth guard
        if (auth()->check()) {
            $user = Auth::user();
            $distributor = User::where("user_type", "Distributor")
                                ->where("distributor_type", "Distributor")
                                ->where("district_id", $user->district_id)
                                ->get();
            return view('backend.Distributor.dis_list', compact('distributor'));
        }

        elseif (auth('employee')->check()) {
            $user = auth('employee')->user()->distributor_id;
            $us = User::find($user);
            $distributor = User::where("user_type", "Distributor")
                                ->where("distributor_type", "Distributor")
                                ->where("district_id", $us->district_id) // Get distributors in the same district as the employee's distributor
                                ->get();
            return view('backend.Distributor.dis_list', compact('distributor'));
        }

        // Optionally, handle cases where no authentication is found
        return redirect()->route('login');  // Or show an error message
    }


    public function agentlist()
    {
        if (auth()->check()) {
            $user = Auth::user();
            $agents = $user->agents;
            return view('backend.Distributor.agent_list', compact('agents'));
        }
        elseif (auth('employee')->check()) {
            $user = auth('employee')->user()->distributor_id;
            $us = User::find($user);
            $agents = $us->agents;
            return view('backend.Distributor.agent_list', compact('agents'));
        }

        return redirect()->route('login');  // Or show an error message
    }


    public function show($id)
    {
        // Fetch the order by ID
        $order = DistributorOrder::findOrFail($id);

        $categories = Category::all();

        $productsQuery = Product::query();
        $products = $productsQuery->paginate(12);

        return view('backend.Distributor.show', compact('order', 'categories', 'products'));
    }

    public function products(Request $request)
    {
        $categories = Category::all();
        $categoryId = $request->input('category_id');

        $productsQuery = Product::query();

        if ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }

        $products = $productsQuery->paginate(12);
        return view('backend.Distributor.products', compact('products', 'categories'));
    }

    public function profile()
    {
        // Check if the user is authenticated via the default auth guard
        if (auth()->check()) {
            $data = auth()->user(); // Get the authenticated user data
            return view('backend.Distributor.profile', compact("data"));
        }

        elseif (auth('employee')->check()) {
            $employee = auth('employee')->user();
            $data = User::find($employee->distributor_id); // Find the distributor by the employee's distributor ID
            return view('backend.Distributor.profile', compact("data"));
        }

        // Optionally, handle cases where no authentication is found
        return redirect()->route('login');  // Or show an error message
    }

}
