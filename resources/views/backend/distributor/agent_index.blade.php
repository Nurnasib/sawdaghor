@extends((auth()->check() && auth()->user()->user_type == 'Distributor') || auth('employee')->check() ? 'backend.Distributor.layouts.app' : 'backend.layouts.app')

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

    .btn-edit, .btn {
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

    .table th, .table td {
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
                        <th>Name</th>
                        <th>Order Date</th>
                        <th>Order Quantity</th>
                        <th>Order Status</th>
                        <th>Assign By</th>
                        <th>Commission</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->user->name ?? "" }}</td>
                            <td>{{ $order->order_date }}</td>
                            @php
                                $totalQuantity = $order->orderdetails->sum('product_quantity') ?? 0;
                            @endphp
                            <td>{{ $totalQuantity }}</td>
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
                                @endif
                            </td>
                            <td>{{ $order->distribute->name ?? 'Not Assign yat' }}</td>
                            <td>
                             @php
                                 $commision = App\Models\DistributerCommission::where("table_id",$order->id)->first();
                             @endphp
                              {{$commision->amount ?? 0}}
                            </td>
                            <td class="text-center">
                                    @if(!auth('employee')->check())
                                    <a href="{{ route('Distributor.dis.orders.edit', $order->id) }}" class="btn btn-edit">Edit</a>
                                    <a href="{{ route('Distributor.dis.orders.show', $order->id) }}" class="btn btn-warning">View</a>
                                    @if (!in_array($order->status, ['Reject', 'deliverd', 'Confirmed']))
                                        <a href="{{ route('agent-orders.reject', $order->id) }}"
                                            class="btn btn-danger reject" data-row="{{ $loop->index }}">Reject</a>
                                    @endif
                                    <a href="{{ route('Distributor.dis.orders.invoice', $order->id) }}" class="btn btn-primary">Invoice</a>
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
    <script>
        $(document).ready(function() {
            $(".reject").on("click", function(e) {
                e.preventDefault();

                let href = $(this).attr("href");
                let button = $(this); // Save the reference to `this` in a variable

                $.ajax({
                    url: href,
                    method: "POST",
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        // Find the closest row and update the button status
                        button.closest('tr').find('.status-btn').removeClass(
                            'btn-warning btn-blue btn-success btn-secondary').addClass(
                            'btn-dark btn-danger').text('Rejected');
                        button.hide(); // Hide the clicked `.reject` button
                    },
                    error: function(xhr) {
                        alert('Error: ' + (xhr.responseJSON.message || 'Something went wrong'));
                    }
                });
            });


        });
    </script>
@endsection

