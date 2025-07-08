@extends('backend.layouts.app')

@section('content')

<!-- <div class="aiz-titlebar text-left mt-2 mb-3">
	<div class=" align-items-center">
       <h1 class="h3">{{translate('Commission History Details')}}</h1>
	</div>
</div> -->

<div class="row">
    <div class="col-md-12 mx-auto">
        <div class="card">
             <form action="{{ route('commission-log-details',['id'=>$id]) }}" method="GET">
                <div class="card-header row gutters-5">
                    <div class="col text-center text-md-left">
                        <h5 class="mb-md-0 h6">{{ translate('Commission History Details') }}</h5>
                    </div>
                    @if(Auth::user()->user_type != 'seller')
                    <div class="col-md-3 ml-auto">
                        <select id="demo-ease" class="form-control form-control-sm aiz-selectpicker mb-2 mb-md-0" name="seller_id">
                            <option value="">{{ translate('Choose Seller') }}</option>
                            @foreach (App\Models\User::where('user_type', '=', 'seller')->get() as $key => $seller)
                                <option value="{{ $seller->shop->user_id }}" {{ ($seller->shop->user_id == $seller_id) ? 'selected' : '' }}>
                                    {{ $seller->shop->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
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
                            <th data-breakpoints="lg">{{ translate('Order Code') }}</th>
                            <th>{{ translate('Price') }}</th>
                            <th>{{ translate('Admin') }}</th>
                            <th>{{ translate('Branch') }}</th>
                            <th>{{ translate('Seller') }}</th>
                            <th>{{ translate('Affiliate') }}</th>
                            <th data-breakpoints="lg">{{ translate('Created At') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order_details as $key => $detail)
                        <tr>
                            <td>{{ ($key+1) }}</td>
                            <td>
                                @if(isset($detail->order))
                                    {{ $detail->order->code }}
                                @else
                                    <span class="badge badge-inline badge-danger">
                                        {{ translate('Order Deleted') }}
                                    </span>
                                @endif
                            </td>
                            <td>{{ single_price($detail->price) }}</td>
                            <td>{{ single_price($detail->admin_profit) }}</td>
                            <td>{{ single_price($detail->branch_profit) }}</td>
                            <td>{{ single_price($detail->seller_profit) }}</td>
                            <td>{{ single_price($detail->affiliate_profit) }}</td>
                            <td>{{ $detail->created_at }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="aiz-pagination mt-4">
                    {{ $order_details->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection