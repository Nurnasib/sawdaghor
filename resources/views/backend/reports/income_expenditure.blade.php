@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 mx-auto">
        <div class="card">
             <form action="{{ route('income-expenditure') }}" method="GET">
                <div class="card-header row gutters-5">
                    <div class="col text-center text-md-left">
                        <h5 class="mb-md-0 h6">{{ translate('Monthly Report') }}</h5>
                    </div>
                    <div class="col-md-3">
                            <select class="form-control aiz-selectpicker" data-live-search="true" id="group_by"
                                name="group_by">
                                <option value="group-by-date" {{($group_by == 'group-by-date') ? 'selected': ''}}>{{ translate('Group By Date') }}</option>
                                <option value="group-by-order" {{($group_by == 'group-by-order') ? 'selected': ''}}>{{ translate('Group By Order') }}</option>
                            </select>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-0">
                            <input type="text" class="form-control form-control-sm aiz-date-range" id="search" name="date_range"@isset($date_range) value="{{ $date_range }}" @endisset placeholder="{{ translate('Daterange') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-md btn-primary" type="submit">
                            {{ translate('Filter') }}
                        </button>
                    </div>
                </div>
            </form>
            <div class="card-body">

                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ translate('Date') }}</th>
                            <th>{{ translate('Order') }}</th>
                            <th>{{ translate('Sell') }}</th>
                            <th>{{ translate('Income') }}</th>
                            <th>{{ translate('Cost') }}</th>
                            <th>{{ translate('Total') }}</th>
                        </tr>
                    </thead>
                    @php
                        $total_sell = 0;
                        $total_income = 0;
                        $total_cost = 0;
                        $total = 0;
                        $totalOrder = 0;
                    @endphp
                    <tbody>
                        @foreach ($income_expenditure as $key => $detail)
                        @php
                            $total_sell += $detail->sell;
                            $total_income += $detail->income;
                            $total_cost += $detail->cost;
                            $total += $detail->total;
                            
                            $orderCount = App\Models\IncomeExpenditure::select(DB::raw('COUNT(id) as totalOrder'))->whereDate('created_at', date($detail->date))->where('source_type','order');
                            if(auth()->user()->user_type == 'branch'){
                                $orderCount = $orderCount->where('branch_id',auth()->user()->branch->id);
                            }

                            $orderCount = $orderCount->first();
                        @endphp
                        <tr>
                            <td width="5%">{{ ($key+1) }}</td>
                            <td width="10%">{{ date('d-M-Y', strtotime($detail->date)) }}</td>
                            <td width="5%">{{ ($orderCount->totalOrder) }}</td>
                            <td width="10%">{{ single_price($detail->sell) }}</td>
                            <td width="10%">{{ single_price($detail->income) }}</td>
                            <td width="10%">{{ single_price($detail->cost) }}</td>
                            <td width="10%">{{ single_price($detail->total) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="card-footer" style="padding: 12px 0;">
                        <table style="width: 100%">
                            <tr>
                                <td width="5%"></td>
                                <td width="10%">Total</td>
                                <td width="5%">{{$totalOrder ?? ''}}</td>
                                <td width="10%">{{single_price($total_sell)}}</td>
                                <td width="10%">{{single_price($total_income)}}</td>
                                <td width="10%">{{single_price($total_cost)}}</td>
                                <td width="10%">{{single_price($total)}}</td>
                            </tr>
                            </table>

                        </div>
                <div class="aiz-pagination mt-4">
                    {{ $income_expenditure->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .card-footer td{
        padding: 1rem 0.75rem;
    }
</style>
@endsection