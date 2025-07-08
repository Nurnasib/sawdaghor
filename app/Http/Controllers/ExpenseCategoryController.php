<?php

namespace App\Http\Controllers;

use App\Models\Accounts;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\CityTranslation;
use App\Models\ExpenseCategory;
use App\Models\State;

class ExpenseCategoryController extends Controller
{
    public function __construct() {
        // Staff Permission Check
        // $this->middleware(['permission:manage_shipping_cities'])->only('index','create','destroy');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $expensecategorys = ExpenseCategory::paginate(15);
        $expensecategorylist = ExpenseCategory::where("parent_id",0)->get();
        return view('backend.setup_configurations.expense_category.index', compact('expensecategorys','expensecategorylist'));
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
        $expenseCategory = new ExpenseCategory();
        $expenseCategory->name = $request->name;
        $expenseCategory->parent_id = $request->parent_id;
        $expenseCategory->save();
        flash('Expense Category has been inserted successfully')->success();
        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
     public function edit(Request $request, $id)
     {
        $expensecategorylist = ExpenseCategory::where("parent_id",0)->get();
         $expensecate = ExpenseCategory::find($id);
         return view('backend.setup_configurations.expense_category.edit', get_defined_vars());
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
        $expenseCategory = ExpenseCategory::findOrFail($id);
        $expenseCategory->name = $request->name;
        $expenseCategory->parent_id = $request->parent_id;
        $expenseCategory->save();

        flash(translate('Category has been updated successfully'))->success();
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
        ExpenseCategory::destroy($id);

        flash(translate('Category has been deleted successfully'))->success();
        return back();
    }

    public function updateStatus(Request $request){
        $city = City::findOrFail($request->id);
        $city->status = $request->status;
        $city->save();

        return 1;
    }
}
