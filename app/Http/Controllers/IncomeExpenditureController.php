<?php

namespace App\Http\Controllers;

use App\Models\IncomeExpenditure;

class IncomeExpenditureController extends Controller
{
    public function calculateOrderIncomeAndExpenditure($order)
    {
        $sell = $order->grand_total;  
        $income = $order->total_profit+$order->shipping_cost;  
        $cost = $order->total_cost;
        $incomeExpenditure = new IncomeExpenditure;
        $incomeExpenditure->branch_id = $order->branch_id;
        $incomeExpenditure->source_id = $order->id;
        $incomeExpenditure->source_type = 'order';
        $incomeExpenditure->sell = $sell;
        $incomeExpenditure->income = $income;
        $incomeExpenditure->cost = $cost;
        $incomeExpenditure->total = $income-$cost;
        $incomeExpenditure->save();
    }
    
    public function affiliateIncomeAndExpenditure($affiliate_log)
    {
        $incomeExpenditure = new IncomeExpenditure;
        $incomeExpenditure->branch_id = $affiliate_log->branch_id;
        $incomeExpenditure->source_id = $affiliate_log->id;
        $incomeExpenditure->source_type = 'referral_user';
        $incomeExpenditure->sell = 0;
        $incomeExpenditure->income = 0;
        $incomeExpenditure->cost = $affiliate_log->amount;
        $incomeExpenditure->total = -$affiliate_log->amount;
        $incomeExpenditure->save();
    }
}
