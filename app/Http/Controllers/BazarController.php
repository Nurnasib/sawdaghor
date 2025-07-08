<?php

namespace App\Http\Controllers;

use App\Models\Bazar;
use Illuminate\Http\Request;

class BazarController extends Controller
{
    public function index()
    {
        if(auth()->user()->user_type == 'admin')
        {
            $bazaars = Bazar::all();
            
        }
        else{
            $bazaars = Bazar::where('user_id',auth()->user()->id)->get();

        }
        return view('backend.setup_configurations.bazar.index', compact('bazaars'));
    }

    public function create()
    {
        return view('backend.setup_configurations.bazar.create');
    }

    public function store(Request $request)

    {

        $request->validate([
            'country_id' => 'required|string',
            'state_id' => 'required|string',
            'city_id' => 'required|string',
            'zone_id' => 'required|string',
            'bazar_name' => 'required|string|max:255',
        ]);

        try {

            $bazar = new Bazar();

            $bazar->country_id = $request->country_id;
            $bazar->user_id = auth()->user()->id;
            $bazar->state_id = $request->state_id;
            $bazar->city_id = $request->city_id;
            $bazar->zone_id = $request->zone_id;
            $bazar->bazar_name = $request->bazar_name;
            if (auth()->user()->user_type == 'admin') {
                $bazar->status = 1;
            } else {
                $bazar->status = 0;
            }

            $bazar->save();

            return redirect()->route('bazars.index')->with('success', 'Bazar created successfully.');
        } catch (\Exception $e) {
            \Log::error('Error creating bazar: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while creating the bazar.');
        }
    }

    public function edit($id)
    {
        $zone = Bazar::findOrFail($id);
        return view('backend.setup_configurations.bazar.edit', compact('zone'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'country_id' => 'required|string',
            'state_id' => 'required|string',
            'city_id' => 'required|string',
            'zone_id' => 'required|string',
            'bazar_name' => 'required|string|max:255',
        ]);

        try {
            $bazar = Bazar::findOrFail($id);

            $bazar->country_id = $request->country_id;
            $bazar->state_id = $request->state_id;
            $bazar->city_id = $request->city_id;
            $bazar->zone_id = $request->zone_id;
            $bazar->bazar_name = $request->bazar_name;


            $bazar->save();

            return redirect()->route('bazars.index')->with('success', 'Bazar updated successfully.');
        } catch (\Exception $e) {
            \Log::error('Error updating bazar: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while updating the bazar.');
        }
    }

    public function status($id)
    {
        $bazar = Bazar::find($id);

        if ($bazar->status == 1) {
            $bazar->status = 0;  // Set the status to 0
            $bazar->save();
            return response()->json(['status' => 'success', 'message' => translate('Bazar Canceled Successfully')]);
        } else {
            $bazar->status = 1;  // Set the status to 1
            $bazar->save();
            return response()->json(['status' => 'success', 'message' => translate('Bazar Approved Successfully')]);
        }
    }


    public function destroy($id)
    {
        $bazar = Bazar::findOrFail($id);
        $bazar->delete();

        return redirect()->route('bazars.index')->with('success', 'Bazar deleted successfully.');
    }

    public function show($id)
    {
        try {
            $bazar = Bazar::findOrFail($id);
            return view('backend.setup_configurations.bazar.show', compact('bazar'));
        } catch (\Exception $e) {
            \Log::error('Error fetching bazar details: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while fetching the bazar details.');
        }
    }
}
