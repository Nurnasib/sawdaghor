@extends(auth()->check() && (auth()->user()->user_type == 'Distributor' || auth('employee')->check())
    ? 'backend.Distributor.layouts.app'
    : 'backend.layouts.app')
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Order</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('order-update.distributor', $order->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- General order information -->
                    <div class="col-md-4 form-group">
                        <label for="order_number">Order Number</label>
                        <input type="text" id="order_number" name="order_number"
                            class="form-control {{ auth()->user()->user_type == 'admin' ? 'text-muted' : '' }}"
                            value="{{ $order->order_number }}" {{ auth()->user()->user_type == 'admin' ? 'readonly' : '' }}>
                    </div>

                    <div class="col-md-4 form-group">
                        <label for="order_date">Order Date</label>
                        <input type="date" id="order_date" name="order_date"
                            class="form-control {{ auth()->user()->user_type == 'admin' ? 'text-muted' : '' }}"
                            value="{{ $order->order_date }}" {{ auth()->user()->user_type == 'admin' ? 'readonly' : '' }}>
                    </div>
                </div>

                <!-- Order details table -->
                <div class="table-responsive my-2">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Price per Unit</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select name="" id="product_id" class="form-control  aiz-selectpicker"
                                        data-live-search="true">
                                        <option value="0">Select Product</option>
                                        @foreach ($products as $val)
                                            <option
                                                data-price="{{ ($order->user->distributor_type ?? '') == 'Super_Distributor' ? $val->super_distributor_price : $val->distributor_price }}"
                                                value="{{ $val->id }}">{{ $val->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" class="form-control" id="qtyval" value="">
                                </td>
                                <td> <input type="text" class="form-control" value=""></td>
                                <td>
                                    <input type="number" class="form-control" id="priceval" value=""
                                        oninput="calculatePrice(this)">
                                </td>
                                <td>
                                    <input type="text" class="form-control price-field" id="totalval" readonly>
                                </td>
                                <td>
                                    <button type="button" class="add btn btn-success btn-sm">Add</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <hr>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Price per Unit</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="order-details-body">
                            @foreach ($order->orderdetails as $detail)
                                @if ($detail->products_id != 0)
                                    <tr>
                                        <td>
                                            <input type="hidden" name="disid[]" value="{{ $detail->id }}">
                                            <input type="hidden" name="products_id[]" value="{{ $detail->products_id }}">
                                            <input type="hidden" name="product_name[]" value="{{ $detail->product_name }}">
                                            <input type="hidden" name="productunit[]" value="{{ $detail->product_unit }}">
                                            {{ $detail->product_name }}
                                        </td>
                                        <td>
                                            <input type="number" name="product_quantity[]" class="form-control" value="{{ $detail->product_quantity }}" readonly>
                                        </td>
                                        <td>{{ $detail->product_unit }}</td>
                                        <td>
                                            <input type="number" name="price_per_unit[]" class="form-control" value="{{ $detail->price }}" oninput="calculatePrice(this)">
                                        </td>
                                        <td>
                                            <input type="text" name="price[]" class="form-control price-field" value="{{  ($detail->product_quantity * $detail->price) }}" readonly>
                                        </td>
                                        <td>
                                            <button class="remove btn btn-danger btn-sm">Remove</button>
                                            <input type="hidden" name="removed_items[]" class="removed-item-id" value="{{ $detail->id }}">
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>

                    <hr>
                    <h3>Custom Product</h3>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Price per Unit</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody id="order-details-body">
                            @foreach ($order->orderdetails as $detail)
                                @if (empty($detail->products_id))

                                    <tr>
                                        <td>{{ $detail->product_name }}</td>
                                        <td>
                                            {{ $detail->product_quantity }}
                                        </td>
                                        <td>{{ $detail->product_unit }}</td>
                                        <td>
                                            {{ $detail->price }}
                                        </td>
                                        <td>
                                            {{ $detail->product_quantity * $detail->price }}
                                        </td>

                                    </tr>
                                    <input type="hidden" name="old_order[]" value="{{ $detail->id }}">
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-success">Update Order</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Calculate price on input change
            function calculatePrice(element) {
                // Get the closest row
                let row = element.closest('tr');

                // Fetch values for quantity and price per unit
                let quantity = parseFloat(row.querySelector('input[name="product_quantity[]"]').value) || 0;
                let pricePerUnit = parseFloat(element.value) || 0;

                // Calculate price and update price field
                let price = (quantity * pricePerUnit).toFixed(2);
                row.querySelector('input[name="price[]"]').value = price;
            }

            // Attach calculatePrice function to all price_per_unit inputs
            document.querySelectorAll('input[name="price_per_unit[]"]').forEach(function(input) {
                input.addEventListener('input', function() {
                    calculatePrice(this);
                });
            });
        });

        $(document).on("click", ".remove", function() {
            if (confirm("Are you sure")) {
                $(this).closest('tr').remove();
            }
        })

        $(document).on("change", "#product_id", function() {
            let selectedOption = $(this).find("option:selected");
            let price = selectedOption.data("price");
            $("#priceval").val(price);
        });
        $(document).on("keyup", "#priceval, #qtyval", function() {
            let price = $("#priceval").val();
            let qty = $("#qtyval").val();
            $("#totalval").val(price * qty);
        });
    </script>


    <script>
        $(document).on("click", ".add", function() {
            // Get values from the current row
            let productName = $('#product_id option:selected').text();
            let productid = $('#product_id option:selected').val();
            let quantity = $('#qtyval').val();
            let unit = $('#qtyval').closest('td').next().find('input')
                .val(); // Assuming the Unit is the next input field
            let pricePerUnit = $('#priceval').val();
            let total = $('#totalval').val();

            // Create a new row with the data
            let newRow = `
        <tr>
            <td>${productName} <input type="hidden" name="product_id[]" value="${productid}">
                <input type="hidden" name="product_name[]" value="${productName}">
            </td>
            <td>${quantity} <input type="hidden" name="product_quantity[]" value="${quantity}"></td>
            <td>${unit} <input type="hidden" name="productunit[]" value="${unit}"></td>
            <td>${pricePerUnit} <input type="hidden" name="price_per_unit[]" value="${pricePerUnit}"></td>
            <td>${total} <input type="hidden" name="producttotal[]" value="${total}"></td>
            <td><button class="remove btn btn-danger btn-sm">Remove</button></td>
        </tr>`;

            // Append the new row to the other table body
            $('#order-details-body').append(newRow);

            // Optionally, clear the input fields after adding the row
            $('#product_id').val(0).change(); // Reset select box
            $('#qtyval').val('');
            $('#priceval').val('');
            $('#totalval').val('');
        });
    </script>
@endsection
