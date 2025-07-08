<?php

namespace App\Http\Controllers;

use App\Models\Accounts;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\Transection;

class IncomeController extends Controller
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
        $income = Income::paginate(15);
        $incomecategorylist = IncomeCategory::get();
        return view('backend.setup_configurations.income.index', compact('income', 'incomecategorylist'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        $category = IncomeCategory::get()->where('status', 'Active')->where('parent_id', 0);
        $accounts = Accounts::get()->where('status', 'Active');
        return view('backend.setup_configurations.income.create', get_defined_vars());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $income = new Income();
        $income->incomecategorie_id = $request->category_id;
        $income->incomesubcategorie_id = $request->subcategory_id ?? 0;
        $income->chartofaccount_id = $request->account_id;
        $income->date = $request->date;
        $income->amount = $request->amount;
        $income->note = $request->note;
        $income->save();

        $transection = new Transection();
        $transection->account_id = $request->account_id;
        $transection->branch_id = $request->branch_id ?? 0;
        $transection->debit = $request->amount;
        $transection->amount = $request->amount;
        $transection->note = $request->note;
        $transection->date = $request->date;
        $transection->payment_id = $income->id;
        $transection->type = 5;
        $transection->user_id = auth()->id();
        $transection->created_by = auth()->id();
        $transection->save();

        flash('Income  has been inserted successfully')->success();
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
        $incomecategorylist = IncomeCategory::where("parent_id", 0)->get();
        $expense = Income::find($id);
        $category = IncomeCategory::get()->where('status', 'Active')->where('parent_id', 0);
        $subcategorys = IncomeCategory::get()->where('status', 'Active')->where('parent_id', $expense->incomecategorie_id);
        $account = Accounts::get()->where('status', 'Active');

        return view('backend.setup_configurations.income.edit', get_defined_vars());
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
        $income = Income::findOrFail($id);
        $income->incomecategorie_id = $request->category_id;
        $income->incomesubcategorie_id = $request->subcategory_id ?? 0;
        $income->chartofaccount_id = $request->account_id;
        $income->date = $request->date;
        $income->amount = $request->amount;
        $income->note = $request->note;
        $income->save();

        $transection['account_id'] = $request->account_id;
        // $transection['branch_id'] = $request->branch_id;
        $transection['debit'] = $request->amount;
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
        Income::destroy($id);
        Transection::where('type', 5)->where('payment_id', $id)->delete();
        flash(translate('Income has been deleted successfully'))->success();
        return back();
    }

    public function show(Request $request) {
        $category_id = $request->catId;
        $subcetegoris = IncomeCategory::get()->where('status', 'Active')->where('parent_id', $category_id);

        if ($subcetegoris) {
            return view('backend.setup_configurations.income.subcategory', get_defined_vars());
        } else {
            echo '<option> No Data Records</option>';
        }
    }
}
