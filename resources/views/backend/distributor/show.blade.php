@extends((auth()->check() && auth()->user()->user_type == 'Distributor') || auth('employee')->check() ? 'backend.Distributor.layouts.app' : 'backend.layouts.app')

@section('content')
    <div class="card shadow-sm border-0 rounded-lg">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">Order Details</h3>
        </div>
        <div class="card-body">
            <!-- Display order date and number -->
            <div class="row mb-4">
                <div class="col-md-6 col-lg-4 form-group">
                    <label for="order_date" class="font-weight-bold">Order Date</label>
                    <input type="date" id="order_date" class="form-control border-0 bg-light"
                        value="{{ $order->order_date }}" readonly>
                </div>

                <div class="col-md-6 col-lg-4 form-group">
                    <label for="order_number" class="font-weight-bold">Order Number</label>
                    <input type="text" id="order_number" class="form-control border-0 bg-light"
                        value="{{ $order->order_number }}" readonly>
                </div>

                <div class="col-md-12 form-group">
                    @if (
                        (auth()->check() && (auth()->user()->user_type == 'staff' || auth()->user()->user_type == 'admin'))
                        || !auth('employee')->check()  // This will allow employee guard to also show the form
                    )
                        <div class="col-md-6 col-lg-4 form-group">
                            <form action="{{ route('orders.updateStatus2', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-0">
                                    <label for="order_status" class="font-weight-bold">Order Status</label>
                                    <select id="order_status" name="status" class="form-control">
                                        <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Processing" {{ $order->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="Confirmed" {{ $order->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="Reject" {{ $order->status == 'Reject' ? 'selected' : '' }}>Reject</option>
                                        <option value="deliverd" {{ $order->status == 'deliverd' ? 'selected' : '' }}>Delivered</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary mt-2">Update Status</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>


                @if (
                    $order->status === 'deliverd' &&
                        (auth()->check() && (auth()->user()->user_type == 'Distributor' || auth('employee')->check())))
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form action="{{ route('orders.addMessage2', $order->id) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="agent_message" class="font-weight-bold">Status</label>
                                    <select name="message" class="form-control" id="">
                                        <option value="Received">Received</option>
                                        <option value="Not Received">Not Received</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            @if ($order->attachments)
                <div class="row mb-4 mx-5 card p-2">
                    <div class="col-12">
                        <h5 class="font-weight-bold">Attachments</h5>
                        <div class="d-flex flex-wrap">
                            @php
                                $attachments = json_decode($order->attachments, true);
                            @endphp
                            @foreach ($attachments as $attachment)
                                <div class="attachment-item m-2">
                                    <a href="{{ static_asset($attachment) }}" target="_blank" download>
                                        <img src="{{ static_asset('PDF_file_icon.svg') }}" alt="PDF"
                                            class="img-fluid rounded shadow-sm" style="height: 50px;">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->orderdetails as $detail)
                            @if ($detail->products_id != 0)
                                <tr>
                                    <td>{{ $detail->product_name }}</td>
                                    <td>{{ $detail->product_quantity }}</td>
                                    <td>{{ $detail->product_unit }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
