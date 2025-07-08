<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pickup;
use Illuminate\Support\Facades\Storage;

class PickupController extends Controller
{
    public function index()
    {
        $pickups = Pickup::all();
        return view('backend.pickups.index', compact('pickups'));
    }

    public function create()
    {
        return view('backend.pickups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pickup_number' => 'nullable|string|max:255',
            'mannager_name' => 'nullable|string|max:255',
            'driver_name' => 'nullable|string|max:255',
            'driver_number' => 'nullable|string|max:20',
            'thumbnail_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone' => 'nullable|string|max:20',
            'driver_number' => 'nullable|string|max:255',
            'driver_name' => 'nullable|string|max:20',
        ]);

        $pickup = new Pickup();
        $pickup->pickup_number = $request->input('pickup_number');
        $pickup->mannager_name = $request->input('mannager_name');
        $pickup->descriptions = $request->input('descriptions');
        $pickup->Product_location = $request->input('Product_location');
        $pickup->pickup_name = $request->input('pickup_name');
        $pickup->phone = $request->input('phone');
        $pickup->driver_name = $request->input('driver_number');
        $pickup->driver_number = $request->input('driver_number');

        if ($request->hasFile('thumbnail_image')) {
            $file = $request->file('thumbnail_image');
            $fileName = 'thumbnail_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/attachments/' . $fileName;
            $file->move(public_path('/uploads/attachments/'), $fileName);
            $pickup->thumbnail_image = $filePath;
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = 'image_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/attachments/' . $fileName;
            $file->move(public_path('/uploads/attachments/'), $fileName);
            $pickup->image = $filePath;
        }

        $pickup->save();

        return redirect()->route('pickups.index')->with('success', 'Pickup created successfully.');
    }

    public function show($id)
    {
        $pickup = Pickup::findOrFail($id);
        return view('backend.pickups.show', compact('pickup'));
    }

    public function edit($id)
    {
        $pickup = Pickup::findOrFail($id);
        return view('backend.pickups.edit', compact('pickup'));
    }

    public function location(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);
        $pickup = Pickup::find($request->pickup_number);
        $pickup->latitude = $request->latitude;
        $pickup->longitude = $request->longitude;
        $pickup->pickup_address = $request->pickup_address;
        $pickup->save();

        flash(translate('Location update successfully'))->success();

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'pickup_number' => 'nullable|string|max:255',
            'mannager_name' => 'nullable|string|max:255',
            'thumbnail_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone' => 'nullable|string|max:20',
            // 'Product_location' => 'required|integer|exists:cities,id',
            'driver_number' => 'nullable|string|max:255',
            'driver_name' => 'nullable|string|max:20',
        ]);

        $pickup = Pickup::findOrFail($id);

        if (auth()->check() && auth()->user()->user_type == 'staff') {
            $pickup->Product_location = $request->input('Product_location');
        } else {
            $pickup->pickup_number = $request->input('pickup_number');
            $pickup->mannager_name = $request->input('mannager_name'); // Corrected spelling
            $pickup->descriptions = $request->input('descriptions'); // Ensure 'descriptions' exists in your model
            $pickup->pickup_name = $request->input('pickup_name');
            $pickup->phone = $request->input('phone');
            $pickup->Product_location = $request->input('Product_location');
            $pickup->driver_name = $request->input('driver_name');
            $pickup->driver_number = $request->input('driver_number');


            // Handle thumbnail_image upload
            if ($request->hasFile('thumbnail_image')) {
                $file = $request->file('thumbnail_image');
                $fileName = 'thumbnail_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $filePath = 'uploads/attachments/' . $fileName;
                $file->move(public_path('uploads/attachments/'), $fileName);
                $pickup->thumbnail_image = $filePath;
            }

            // Handle image upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $fileName = 'image_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $filePath = 'uploads/attachments/' . $fileName;
                $file->move(public_path('uploads/attachments/'), $fileName);
                $pickup->image = $filePath;
            }
        }

        // Save the updated pickup
        $pickup->save();

        // Redirect based on user type
        if (auth()->check() && auth()->user()->user_type == 'staff') {
            return redirect()->back()->with('success', translate('Pickup location updated successfully'));
        }

        return redirect()->route('pickups.index')->with('success', 'Pickup updated successfully.');
    }




    public function destroy($id)
    {
        $pickup = Pickup::findOrFail($id);
        $pickup->delete();

        return redirect()->route('pickups.index')->with('success', 'Pickup deleted successfully.');
    }
}
