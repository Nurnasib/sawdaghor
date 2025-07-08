<?php

namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\Category;
use App\Models\DistributorOrder;
use App\Models\Product;
use App\Models\User;
use App\Notifications\EmailVerificationNotification;
use Auth;
use Hash;
use Illuminate\Http\Request;

class DistributorController extends Controller
{

    public function index()
    {

        $distributors = User::where('user_type', 'distributor')->get();

        return view('backend.distributor.index', compact('distributors'));
    }
    public function invoice2($id)
    {
        $order = DistributorOrder::with('orderdetails')->findOrFail($id);


        return view('backend.Distributor.orders_invoice', compact('order'));
    }
    public function dashboard()
    {

        return view('backend.distributor.dashboard');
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
    public function updateStatus2(Request $request, $id)
    {
        $order = DistributorOrder::findOrFail($id);
        $order->status = $request->input('status');
        $order->approved_by = auth()->user()->user_type;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully');
    }
    public function updateStatus(Request $request)
    {
        $distributor = User::find($request->id);

        if ($distributor) {
            $distributor->status = $request->status ? 1 : 0;
            $distributor->save();

            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error', 'message' => 'Distributor not found']);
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

    public function store(Request $request)
    {
        $user = new User();
        $user->name = $request->name;
        $user->Mother_name = $request->Mother_name;
        $user->Father_name = $request->Father_name;
        $user->Date_of_birth = $request->Date_of_birth;
        $user->email = $request->email;
        $user->unique_id = 'Distributor' . rand(100000, 999999);
        $user->phone = $request->phone;
        $user->company_name = $request->company_name;
        $user->company_address = $request->company_address;
        // $user->company_phone = $request->company_phone;
        $user->business_type = $request->business_type;
        $user->password = Hash::make($request->password);

        $fileFields = [
            'Trade_license' => 'trade_license',
            'Tin_certificate' => 'tin_certificate',
            'company_banner' => 'banner_image',
            'owner_image' => 'owner_image',
            'nid' => 'nid_image',
        ];

        foreach ($fileFields as $input => $dbField) {
            if ($request->hasFile($input)) {
                $file = $request->file($input);
                $fileName = $input . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $filePath = '/uploads/attachments/' . $fileName;
                $file->move(public_path('/uploads/attachments/'), $fileName);
                $user->$dbField = $filePath;
            }
        }

        if (Auth::check() && Auth::user()->user_type == 'admin') {
            $user->status = 1;
        } else {
            $user->status = 0;
        }


        $user->user_type = "Distributor";

        $user->save();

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
