@extends((auth()->check() && auth()->user()->user_type == 'Distributor') || auth('employee')->check() ? 'backend.Distributor.layouts.app' : 'backend.layouts.app')

@section('content')
<div class="container mt-5">
    <!-- Table for Orders -->
    <table class="table table-striped table-bordered" id="systemDatatable">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Status</th>
                <th>Order Date</th>
                <th>Product Quantity</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $order->order_number }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ $order->created_at->format('d M Y') }}</td>
                <td>{{ $order->orderdetails->sum('product_quantity') }}</td>
            </tr>

            @endforeach
        </tbody>
    </table>
</div>

DistributorOrder::where('distributor_id', auth()->user()->id)->where('status', 'processing')->count()

@endsection
<script>
    $(document).ready(function() {
        var table = $('#ordersTable');

        if (table.find('tbody tr').length > 1) {
            table.DataTable({
                "paging": true,
                "searching": true,
                "info": true
            });
        }
    });
</script>
