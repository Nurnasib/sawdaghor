@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-auto">
            <h1 class="h3">{{translate('All Collection List')}}</h1>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-header d-block d-lg-flex">
        <h5 class="mb-0 h6">{{translate('Collection List')}}</h5>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{translate('Branch')}}</th>
                    <th class="text-center">{{translate('Collected Amount')}}</th>
                    <th class="text-right">{{translate('Created At')}}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($collections as $key => $collection)

                <tr>
                <td>{{ ($key+1) + ($collections->currentPage() - 1)*$collections->perPage() }}</td>
                    <td>
                        {{ $collection->branch->branch_name }}
                    </td>
                    <td class="text-center">
                        {{ single_price($collection->amount) }}
                    </td>
                    <td class="text-right">
                        {{$collection->created_at}}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $collections->appends(request()->input())->links() }}
        </div>
    </div>
</div>

@endsection
