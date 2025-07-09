<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use App\Models\Country;
use App\Models\BranchCollection;
use App\Models\Zone;
use Hash;

class BranchController extends Controller
{
    public function __construct() {
        // Branch Permission Check
        $this->middleware(['permission:view_all_branches'])->only('index');
        $this->middleware(['permission:add_branch'])->only('create');
        $this->middleware(['permission:edit_branch'])->only('edit');
        $this->middleware(['permission:delete_branch'])->only('destroy');
    }

     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $branches = Branch::whereHas('user')->paginate(50);
        return view('backend.branch.index', compact('branches'));
    }

       /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::where('id','!=',1)->orderBy('id', 'desc')->get();
        return view('backend.branch.create', compact('roles'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(User::where('email', $request->email)->first() == null){
            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->mobile;
            $user->country_id  = $request->country_id;
            $user->state_id = $request->state_id;
            $user->city_id= $request->city_id;
            $user->zone_id= $request->zone_id;
            // $user->bazar_id= $request->bazar_id;
            $user->address = $request->address;
            $user->user_type = "Merchant";
            $user->password = Hash::make($request->password);
            if($user->save()){
                $branch = new Branch;
                $branch->branch_name = $request->branch_name;
                $branch->commission = $request->commission;
                $branch->delivery_fee = $request->delivery_fee;
                $branch->user_id = $user->id;
                $branch->role_id = $request->role_id;
                $user->assignRole(Role::findOrFail($request->role_id)->name);
                if($branch->save()){
                    flash(translate('Merchant has been inserted successfully'))->success();
                    return redirect()->route('branches.index');
                }
            }
        }

        flash(translate('Email already used'))->error();
        return back();
    }


     /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $branch = Branch::findOrFail(decrypt($id));
        $roles = $roles = Role::where('id','!=',1)->orderBy('id', 'desc')->get();
        $countries = Country::where('status', 1)->get();
        return view('backend.branch.edit', compact('branch', 'roles', 'countries'));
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
        $branch = Branch::findOrFail($id);
        $user = $branch->user;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->mobile;
        $user->country_id  = $request->country_id;
        $user->state_id = $request->state_id;
        $user->city_id= $request->city_id;
        $user->address = $request->address;
        if(strlen($request->password) > 0){
            $user->password = Hash::make($request->password);
        }
        if($user->save()){
            $branch->branch_name = $request->branch_name;
            $branch->commission = $request->commission;
            $branch->delivery_fee = $request->delivery_fee;
            $branch->user_id = $user->id;
            $branch->role_id = $request->role_id;
            if($branch->save()){
            $user->country_id  = $request->country_id;
                $user->syncRoles(Role::findOrFail($request->role_id)->name);
                flash(translate('Branch has been updated successfully'))->success();
                return redirect()->route('branches.index');
            }
        }

        flash(translate('Something went wrong'))->error();
        return back();
    }
    public function getUnion(Request $request)
    {
        $city_id = $request->input('city_id');
        $unions = Zone::where('upozilla_id', $city_id)->get();

        $options = '<option value="">'.translate('Select Union').'</option>';
        foreach ($unions as $union) {
            $options .= '<option value="'.$union->id.'">'.$union->name.'</option>';
        }

        return response()->json($options);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        User::destroy(Branch::findOrFail($id)->user->id);
        if(Branch::destroy($id)){
            flash(translate('Branch has been deleted successfully'))->success();
            return redirect()->route('branches.index');
        }

        flash(translate('Something went wrong'))->error();
        return back();
    }
    /**
     * Collection form from Delivery boy.
     *
     * @return \Illuminate\Http\Response
     */
    public function collection_form_modal(Request $request) {
        $branch = Branch::find($request->id);

        return view('backend.branch.collection_form', compact('branch'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function collection_form(Request $request) {
        $branch = Branch::find($request->branch_id);

		if($request->payout_amount > $branch->du_to_admin){
            flash(translate('Collection Amount Can Not Be Larger Than Earning Amount'))->error();
            return redirect()->route('branches.index');
        }

        $branch->profit -= $request->payout_amount;
        $branch->du_to_admin -= $request->payout_amount;

        if($branch->save()){
            $branch_collection          = new BranchCollection;
            $branch_collection->branch_id = $request->branch_id;
            $branch_collection->amount = $request->payout_amount;
            $branch_collection->save();

            flash(translate('Branch collection Successfully'))->success();
        } else {
            flash(translate('Something went wrong'))->error();
        }

        return redirect()->route('branches.index');
    }

     /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function collection_histories(Request $request) {
        $collections = BranchCollection::paginate(50);
        // dd($collection);
        return view('backend.branch.collection_histories', compact('collections'));
    }
}
