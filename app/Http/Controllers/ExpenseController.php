<?php

namespace App\Http\Controllers;

use App\Models\Accounts;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Transection;

class ExpenseController extends Controller
{
    public function __construct()
    {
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
        $expenses = Expense::paginate(15);
        $expensecategorylist = ExpenseCategory::get();
        return view('backend.setup_configurations.expense.index', compact('expenses', 'expensecategorylist'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        $category = ExpenseCategory::get()->where('status', 'Active')->where('parent_id', 0);
        $accounts = Accounts::get()->where('status', 'Active');
        return view('backend.setup_configurations.expense.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $expense = new Expense();
        $expense->expensecategorie_id = $request->category_id;
        $expense->expensesubcategorie_id = $request->subcategory_id ?? 0;
        $expense->chartofaccount_id = $request->account_id;
        $expense->date = $request->date;
        $expense->pickup_id = $request->pickup_id;
        $expense->amount = $request->amount;
        $expense->note = $request->note;
        $expense->save();

        $transection = new Transection();
        $transection->account_id = $request->account_id;
        $transection->branch_id = $request->branch_id ?? 0;
        $transection->credit = $request->amount;
        $transection->amount = $request->amount;
        $transection->note = $request->note;
        $transection->date = $request->date;
        $transection->payment_id = $expense->id;
        $transection->type = 4;
        $transection->user_id = auth()->id();
        $transection->created_by = auth()->id();
        $transection->save();

        flash('Expense  has been inserted successfully')->success();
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
        $expensecategorylist = ExpenseCategory::where("parent_id", 0)->get();
        $expense = Expense::find($id);
        $category = ExpenseCategory::get()->where('status', 'Active')->where('parent_id', 0);
        $subcategorys = ExpenseCategory::get()->where('status', 'Active')->where('parent_id', $expense->expensecategorie_id);
        $account = Accounts::get()->where('status', 'Active');

        return view('backend.setup_configurations.expense.edit', get_defined_vars());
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
        // dd( $request->all());
        $expense = Expense::findOrFail($id);
        $expense->expensecategorie_id = $request->category_id;
        $expense->pickup_id = $request->pickup_id;
        $expense->expensesubcategorie_id = $request->subcategory_id ?? 0;
        $expense->chartofaccount_id = $request->account_id;
        $expense->date = $request->date;
        $expense->amount = $request->amount;
        $expense->note = $request->note;
        $expense->save();

        $transection['account_id'] = $request->account_id;
        // $transection['branch_id'] = $request->branch_id;
        $transection['credit'] = $request->amount;
        $transection['amount'] = $request->amount;
        $transection['note'] = $request->note;
        $transection['date'] = $request->date;
        $transection['updated_by'] = auth()->user()->id;
        Transection::where('payment_id', $id)->update($transection);

        flash(translate('Expense has been updated successfully'))->success();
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
        Expense::destroy($id);
        Transection::where('type', 4)->where('payment_id', $id)->delete();
        flash(translate('Expense has been deleted successfully'))->success();
        return back();
    }

    public function show(Request $request) {
        $category_id = $request->catId;
        $subcetegoris = ExpenseCategory::get()->where('status', 'Active')->where('parent_id', $category_id);

        if ($subcetegoris) {
            return view('backend.setup_configurations.expense.subcategory', get_defined_vars());
        } else {
            echo '<option> No Data Records</option>';
        }
    }
}
