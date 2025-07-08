@extends((auth()->check() && auth()->user()->user_type == 'Distributor') || auth('employee')->check() ? 'backend.Distributor.layouts.app' : 'backend.layouts.app')

@section('content')
    <div class="card shadow-sm border-0 rounded-lg">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">Order Status</h3>
        </div>

        <!-- Display order details in a table -->
        <div class="table-responsive p-3">
            <table id="systemDatatable" class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr class="text-center">
                        <th class="text-center">Product Name</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-center">Asking Price</th>
                        <th class="text-center">Unit</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order as $agentOrder)
                        @foreach ($agentOrder->orderdetails as $detail)
                            <tr class="text-center">
                                <td>{{ $detail->product_name }}</td>
                                <td>{{ $detail->product_quantity }}</td>
                                <td>{{ $detail->price }}</td>
                                <td>{{ $detail->product_unit }}</td>
                                <td>{{ $agentOrder->status }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')



@endsection
