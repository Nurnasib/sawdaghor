<?php

namespace App\Http\Controllers;

use App\Models\Accounts;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\CityTranslation;
use App\Models\ExpenseCategory;
use App\Models\StaffsPosition;
use App\Models\State;

class StaffsPositionController extends Controller
{
    public function __construct() {

    }

    public function index(Request $request)
    {
        $staffs = StaffsPosition::paginate(15);
        return view('backend.setup_configurations.staffs_position.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $Staffsposition = new StaffsPosition();
        $Staffsposition->name = $request->name;
        $Staffsposition->save();

        flash('Staffs Position has been inserted successfully')->success();
        return back();
    }

    /**
     * Display the specified resource.
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

     public function edit(Request $request, $id)
     {
         $staffsPosition = StaffsPosition::find($id);
         return view('backend.setup_configurations.staffs_position.edit', get_defined_vars());
     }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $staffsPosition = StaffsPosition::findOrFail($id);
        $staffsPosition->name = $request->name;
        $staffsPosition->save();

        flash(translate('Staffs Position has been updated successfully'))->success();
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        StaffsPosition::destroy($id);
        flash(translate('Staffs Position has been deleted successfully'))->success();
        return back();
    }

    public function updateStatus(Request $request){
        $city = City::findOrFail($request->id);
        $city->status = $request->status;
        $city->save();

        return 1;
    }
}
