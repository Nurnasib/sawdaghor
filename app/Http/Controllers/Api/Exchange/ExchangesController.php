<?php

namespace App\Http\Controllers\Api\Exchange;

use App\Http\Controllers\Controller;
use App\Models\Accounts;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Transection;
use Illuminate\Http\Request;

class ExchangesController extends Controller
{
    public function index($id)
    {
        $transection = Transection::where('user_id', $id)->pluck('payment_id');

        $income = Expense::with(['category', 'chartOfaccount'])
            ->whereIn('id', $transection)
            ->paginate(15);

        $incomecategorylist = ExpenseCategory::where('status', 'Active')->get();

        return response()->json(
            $income->map(function ($incomeItem) {
                return [
                    'id' => $incomeItem->id,
                    'category_name' => $incomeItem->category->name ?? '-',
                    'account_name' => $incomeItem->chartOfaccount->account_name ?? '-',
                    'date' => $incomeItem->date,
                    'amount' => $incomeItem->amount,
                    'note' => $incomeItem->note ?? '-',

                ];
            }),
        );
    }

    public function categorylist()
    {

        $categories = ExpenseCategory::where("parent_id",0)->get();
        $categoriesList = [];

        foreach ($categories as $category) {

            $p['id'] = $category->id;
            $p['category_name'] = $category->name;
            $categoriesList[] = $p;
        }
        return response()->json($categoriesList);
    }
    public function subcategorylist($id)
    {

        $categories = ExpenseCategory::where('parent_id',$id)->get();
        $categoriesList = [];

        foreach ($categories as $category) {

            $p['id'] = $category->id;
            $p['category_name'] = $category->name;
            $categoriesList[] = $p;
        }
        return response()->json($categoriesList);
    }

    public function account() {
        $accounts = Accounts::get()->where('status', 'Active');

        foreach($accounts as $account){
            $allaccount[] =[
                'id' => $account->id,
                'account_name' => $account->account_name,

            ];
        }
            return response()->json($allaccount);

    }
    public function storecategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:income_categories,id', // Optional, if you have a parent category
        ]);

        $incomeCategory = new ExpenseCategory();
        $incomeCategory->name = $request->name;

        $incomeCategory->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Income Category has been inserted successfully.',
            'data' => $incomeCategory
        ], 201);
    }

    public function subcategorystore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:income_categories,id', // Optional, if you have a parent category
        ]);

        $incomeCategory = new ExpenseCategory();
        $incomeCategory->name = $request->name;
        $incomeCategory->parent_id = $request->parent_id;

        $incomeCategory->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Income Sub-Category has been inserted successfully.',
            'data' => $incomeCategory
        ], 201);
    }


    /**
     * Show the form for creating a new income.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $category = ExpenseCategory::where('status', 'Active')->where('parent_id', 0)->get();
        $accounts = Accounts::where('status', 'Active')->get();

        return response()->json([
            'categories' => $category,
            'accounts' => $accounts
        ], 200);
    }

    /**
     * Store a newly created income.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id)
    {


        $income = new Expense();
        $income->expensecategorie_id = $request->category_id;
        $income->expensesubcategorie_id = $request->subcategory_id ?? 0;
        $income->chartofaccount_id = $request->account_id;
        $income->pickup_id = $request->pickup_id;
        $income->date = $request->date;
        $income->amount = $request->amount;
        $income->note = $request->note;

        // Save the Income model
        $income->save();

        $transection = new Transection();
        $transection->account_id = $request->account_id;
        $transection->branch_id = $request->branch_id ?? 0;
        $transection->debit = $request->amount;
        $transection->amount = $request->amount;
        $transection->note = $request->note;
        $transection->date = $request->date;
        $transection->payment_id = $income->id;  // Link the transaction to the income
        $transection->type = 5;  // Transaction type for income
        $transection->user_id = $id;
        $transection->created_by = $id;

        // Save the Transection model
        $transection->save();

        // Return the response with success message and data
        return response()->json([
            'status' => 'success',
            'message' => 'Expense has been inserted successfully.',
            'data' => $income,
            'transaction' => $transection
        ], 201);
    }

    /**
     * Show the form for editing the specified income.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $income = Expense::find($id);

        if (!$income) {
            return response()->json([
                'status' => 'error',
                'message' => 'Income not found.'
            ], 404);
        }

        $categories = ExpenseCategory::where('status', 'Active')->where('parent_id', 0)->get();
        $subcategorys = ExpenseCategory::where('status', 'Active')->where('parent_id', $income->incomecategorie_id)->get();
        $accounts = Accounts::where('status', 'Active')->get();

        return response()->json([
            'id' => $income->id,
            'category_name' => $income->category->name ?? '-',
            'account_name' => $income->chartOfaccount->account_name ?? '-',
            'date' => $income->date,
            'amount' => $income->amount,
            'note' => $income->note ?? '-',

        ], 200);
    }


    /**
     * Update the specified income.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id,$updatedid)
    {


        $income = Expense::find($id);

        if (!$income) {
            return response()->json([
                'status' => 'error',
                'message' => 'Income not found.'
            ], 404);
        }

        $income->expensecategorie_id = $request->category_id;
        $income->expensesubcategorie_id = $request->subcategory_id ?? 0;
        $income->chartofaccount_id = $request->account_id;
        $income->date = $request->date;
        $income->amount = $request->amount;
        $income->note = $request->note;

        $income->save();

        $transection = Transection::where('payment_id', $id)->first();

        if ($transection) {
            $transection->account_id = $request->account_id;
            $transection->debit = $request->amount;
            $transection->amount = $request->amount;
            $transection->note = $request->note;
            $transection->date = $request->date;
            $transection->updated_by = $updatedid;

            // Save the updated transaction
            $transection->save();
        }

        // Return the success response with updated data
        return response()->json([
            'status' => 'success',
            'message' => 'Income has been updated successfully.',
            'data' => $income,
            'transaction' => $transection
        ], 200);
    }




    /**
     * Remove the specified income.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $income = Expense::find($id);

        if (!$income) {
            return response()->json([
                'status' => 'error',
                'message' => 'Income not found.'
            ], 404);
        }

        Transection::where('payment_id', $id)->where('type', 5)->delete();
        $income->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Income has been deleted successfully.'
        ], 200);
    }

    /**
     * Show subcategories based on category id.
     *
     * @param  int  $category_id
     * @return \Illuminate\Http\Response
     */
    public function showSubcategories(Request $request)
    {
        $category_id = $request->catId;
        $subcategories = ExpenseCategory::where('status', 'Active')->where('parent_id', $category_id)->get();

        if ($subcategories->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No subcategories found.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'subcategories' => $subcategories
        ], 200);
    }
}
