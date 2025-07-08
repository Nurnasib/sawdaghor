<?php

namespace App\Http\Controllers\Agentdist;

use App\Http\Controllers\Controller;
use App\Models\AgentOrder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function dashboard()
    {

        return view('backend.agent.dashboard');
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
        return view('backend.agent.products', compact('products', 'categories'));
    }

    public function edit(Request $request)
    {
        $agent = User::findOrFail($request->id);
        return response()->json($agent); // Return agent data as JSON
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'distributor_name' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'company_banner_image' => 'nullable|string|max:255',
            'company_owner_image' => 'nullable|string|max:255',
            'nid_image' => 'nullable|string|max:255',
            'company_owner_phone' => 'nullable|string|max:255',
            'business_type' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed', // Ensure password is only required if provided
        ]);

        $agent = User::findOrFail($request->id);

        $agent->name = $request->name;
        $agent->email = $request->email;
        $agent->phone = $request->phone;
        $agent->mother_name = $request->mother_name;
        $agent->father_name = $request->father_name;
        $agent->date_of_birth = $request->dob;
        $agent->distributor_name = $request->distributor_name;
        $agent->company_name = $request->company_name;
        $agent->company_address = $request->company_address;
        $agent->company_banner_image = $request->company_banner_image;
        $agent->company_owner_image = $request->company_owner_image;
        $agent->nid_image = $request->nid_image;
        $agent->company_owner_phone = $request->company_owner_phone;
        $agent->business_type = $request->business_type;

        // Update password if provided
        if ($request->filled('password')) {
            $agent->password = bcrypt($request->password);
        }

        $agent->save();

        flash(translate('User Updated Succesfully'))->success();


        return redirect()->back();
    }
}
