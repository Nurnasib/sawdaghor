<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PackageDetails;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PackageController extends Controller
{
    // Display a listing of the packages
    public function index()
    {
        $packages = Package::all();

        return view('backend.package.index', compact('packages'));
    }

    public function list()
    {

        $packageDetail = PackageDetails::all();
        return view('backend.package.list', compact('packageDetail'));

    }

    public function package($id)
    {
        if (auth()->check()) {
            $packages = Package::find($id);
            return view('backend.package.payment', compact('packages'));
        } else {
            // Flash a message to the session
            flash(translate('please login first'))->error(); // or ->warning(), ->success(), depending on the type of message
            return back();
        }
    }


    // Show the form for creating a new package
    public function create()
    {
        return view('backend.package.create');
    }

    public function storePackageDetail(Request $request)
    {
        $request->validate([]);
        $check = PackageDetails::where("customer_id",Auth::id())->where("package_id",$request->package_id)->where("status","not_active")->first();

        if($check){
            flash(translate('You already Request One, Please wait for approve'))->error();
        }else{
            $packageDetail = new PackageDetails();
            $packageDetail->customer_id = Auth::id();
            $packageDetail->active_date = $request->active_date;
            $packageDetail->package_id = $request->package_id;
            $packageDetail->amount = $request->amount;
            $packageDetail->discount = $request->discount;
            $packageDetail->method = $request->method;
            $packageDetail->expiry_date = $request->expiry_date;
            $packageDetail->payment_status = $request->payment_status ?? 'not_paid';
            $packageDetail->status = $request->status ?? 'not_active';
            $packageDetail->save();
            flash(translate('Package Request succesfull'))->success();
        }


        return redirect()->back();
    }


public function updatePackageDetail(Request $request, $id)
{
    // Validate the incoming request data
    $request->validate([
        'payment_status' => 'nullable|in:paid,not_paid',
        'status' => 'nullable|in:active,not_active,reject',
    ]);

    $packageDetail = PackageDetails::findOrFail($id);

    $packageDetail->payment_status = $request->payment_status;
    // $packageDetail->discount = $request->discount;

    if ($request->payment_status === 'paid') {
        $packageDetail->active_date = Carbon::now()->format('Y-m-d'); // Format as needed
    }

    $packageDetail->status = $request->status;

    $packageDetail->save();

    // Flash success message
    flash(translate('Package updated successfully'))->success();

    return redirect()->back();
}




    // Store a newly created package in storage
    public function store(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'package_name' => 'nullable|string|max:255',
            'package_amount' => 'nullable|string|max:255',
            'package_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'package_price' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Create a new package
        $package = new Package();
        $package->package_name = $request->package_name;
        $package->package_amount = $request->package_amount;
        $package->discount = $request->discount;

        $package->package_image = imageupload($request, 'package_image');


        $package->package_price = $request->package_price;
        $package->package_icon = imageupload($request, 'package_icon');
        $package->save();

        return redirect()->route('package.index')->with('success', 'Package created successfully.');
    }

    // Display the specified package
    public function show($id)
    {
        $package = Package::findOrFail($id);
        return view('backend.package.show', compact('package'));
    }

    // Show the form for editing the specified package
    public function edit($id)
    {
        $package = Package::findOrFail($id);
        return view('backend.package.edit', compact('package'));
    }

    // Update the specified package in storage
    public function update(Request $request, $id)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'package_name' => 'nullable|string|max:255',
            'package_amount' => 'nullable|string|max:255',
            'package_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'package_price' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Find the package by ID
        $package = Package::findOrFail($id);

        // Update the package details
        $package->package_name = $request->package_name;
        $package->package_amount = $request->package_amount;
        $package->discount = $request->discount;

        $package->package_image = imageUpload($request, 'package_image', $package->package_image); // retain existing if no new upload

        $package->package_icon = imageUpload($request, 'package_icon', $package->package_icon); // retain existing if no new upload

        $package->package_price = $request->package_price;

        $package->save();

        return redirect()->route('package.index')->with('success', 'Package updated successfully.');
    }

    // Remove the specified package from storage
    public function destroy($id)
    {
        // Find the package by ID
        $package = Package::findOrFail($id);

        $package->delete();
        return redirect()->route('package.index')->with('success', 'Package deleted successfully.');
    }
}
