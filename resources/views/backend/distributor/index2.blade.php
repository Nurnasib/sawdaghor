@extends((auth()->user()->user_type ?? auth('employee')->check()) == 'Distributor' ? 'backend.Distributor.layouts.app' : 'backend.layouts.app')

<style>
    .status-btn {
        display: inline-block;
        padding: 0.5em 1em;
        border-radius: 30px;
        color: #fff;
        font-size: 0.75em;
        font-weight: 700;
        text-align: center;
        line-height: 1.5;
        min-width: 120px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .btn-warning {
        background-image: linear-gradient(45deg, #ffca28, #ff9800);
    }

    .btn-blue {
        background-image: linear-gradient(45deg, #007bff, #0056b3);
    }

    .btn-success {
        background-image: linear-gradient(45deg, #28a745, #218838);
    }

    .btn-secondary {
        background-image: linear-gradient(45deg, #6c757d, #5a6268);
    }

    .btn-edit,
    .btn {
        border-radius: 30px;
        padding: 0.375rem 0.75rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .btn-edit {
        background-image: linear-gradient(45deg, #17a2b8, #138496);
        color: #fff;
        text-decoration: none;
    }

    .btn-edit:hover {
        background-image: linear-gradient(45deg, #138496, #117a8b);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }

    .attachment-link {
        color: #007bff;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .attachment-link:hover {
        text-decoration: underline;
        color: #0056b3;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    .btn:hover {
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }
</style>

@section('content')
<div class="card-body">
    <div class="table-responsive my-2">
        <table id="systemDatatable" class="display table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>Sl</th>
                    <th>Order Number</th>
                    <th>Distributor Name</th>
                    <th>Order Date</th>
                    <th>Total Quantity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <!-- Serial Number -->
                        <td>{{ $loop->iteration }}</td>

                        <!-- Order Details -->
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->user->name ?? 'N/A' }}</td>
                        <td>{{ $order->order_date }}</td>

                        <!-- Total Quantity -->
                        @php
                            $totalQuantity = $order->orderdetails->sum('product_quantity') ?? 0;
                        @endphp
                        <td>{{ $totalQuantity }}</td>

                        <!-- Order Status -->
                        <td class="text-center">
                            @if ($order->status === 'Pending')
                                <span class="status-btn btn-warning">Pending</span>
                            @elseif($order->status === 'Processing')
                                <span class="status-btn btn-primary">Processing</span>
                            @elseif($order->status === 'Confirmed')
                                <span class="status-btn btn-success">Confirmed</span>
                            @elseif($order->status === 'deliverd')
                                <span class="status-btn btn-info">Delivered</span>
                            @elseif($order->status === 'Reject')
                                <span class="status-btn btn-dark">Rejected</span>
                            @else
                                <span class="status-btn btn-secondary">Unknown</span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="d-flex" style="gap: 5px;">
                            @php
                                $employeeAuthenticated = auth('employee')->check();
                                $adminAuthenticated = auth()->check() && auth()->user()->user_type == 'admin';
                                $distributorAuthenticated = auth()->check() && auth()->user()->user_type == 'Distributor';
                            @endphp

                            @if ($employeeAuthenticated)
                                <!-- Actions for employee -->
                                <a href="{{ route('Distributor.orders.show', $order->id) }}" class="btn btn-sm btn-success">Show</a>
                                <a href="{{ route('distributor-orders.invoice', $order->id) }}" class="btn btn-sm btn-primary">Invoice</a>
                            @elseif ($adminAuthenticated)
                                <!-- Actions for admin -->
                                <a href="{{ route('distributor.edit', $order->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <a href="{{ route('distributor.show', $order->id) }}" class="btn btn-sm btn-info">View</a>

                                @if (!in_array($order->status, ['Reject', 'deliverd', 'Confirmed']))
                                    <a href="{{ route('distributor-orders.reject', $order->id) }}" class="btn btn-sm btn-danger reject" data-row="{{ $loop->index }}">Reject</a>
                                @endif

                                <a href="{{ route('distributor-orders.invoice', $order->id) }}" class="btn btn-sm btn-primary">Invoice</a>
                            @elseif ($distributorAuthenticated)
                                <!-- Actions for Distributor -->
                                <a href="{{ route('Distributor.orders.show', $order->id) }}" class="btn btn-sm btn-success">Show</a>
                                <a href="{{ route('distributor-orders.invoice', $order->id) }}" class="btn btn-sm btn-primary">Invoice</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $(".reject").on("click", function(e) {
                e.preventDefault();

                let href = $(this).attr("href");

                $.ajax({
                    url: href,
                    method: "POST",
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        $(this).closest('tr').find('.status-btn', 'reject').removeClass(
                            'btn-warning btn-blue btn-success btn-secondary').addClass(
                            'btn-dark').text('Rejected');
                        $(this).hide();
                    }.bind(this),
                    error: function(xhr) {
                        alert('Error: ' + (xhr.responseJSON.message || 'Something went wrong'));
                    }
                });
            });

            // Initialize DataTable

        });
    </script>
@endsection
