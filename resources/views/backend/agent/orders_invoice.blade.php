@extends(auth()->user()->user_type == 'agent' ? 'backend.agent.layouts.app' : (auth()->user()->user_type == 'Distributor' ? "backend.Distributor.layouts.app" : 'backend.layouts.app'))

@section('content')
    <style>
        /* Add your custom styles here for the invoice */
        body {
            font-family: Arial, sans-serif;
        }

        .invoice {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            position: relative;
        }

        .invoice-header,
        .invoice-footer {
            text-align: center;
        }

        .invoice-header h1 {
            margin: 0;
        }

        .invoice-header .contact-info {
            margin-top: 10px;
        }

        .invoice-date {
            text-align: center;
            margin: 20px 0;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .invoice-table th,
        .invoice-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .invoice-table th {
            background-color: #f4f4f4;
        }

        .print-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #007bff;
            color: #fff;
            font-size: 1em;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }

        .print-button:hover {
            background-color: #0056b3;
        }

        .invoice-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            font-size: 0.9em;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        @media print {
            .print-button {
                display: none;
            }

            .invoice {
                border: 1px solid #ddd;
            }

            .invoice-table th,
            .invoice-table td {
                border: 1px solid #ddd;
            }

            .no-print {
                display: none !important;
            }
            .no-print-footer {
                display: none !important;
            }
        }
    </style>

    <button class="print-button" onclick="printInvoice()">Print Invoice</button>

    <div class="invoice" id="invoice">
        <div class="invoice-header d-flex justify-content-between flex-wrap">
            <div>
                <p><img src="{{ static_asset('Nitya-Panya-Logo-01.png') }}"
                        style="width: 180px; height:100px" alt="Image description"></p>
            </div>
            <div>
                <h1>Nityapanyabd</h1>
                <div>
                    <span>Address: Flat# 101, House# 14,<br>
                        Road# 06, Gulshan# 1,<br>
                        Dhaka, Bangladesh</span><br>
                    <span>Phone: 02-226601231</span>
                </div>
            </div>
            <div class="d-flex flex-column">
                <span class="font-weight-bold">Receive Notice</span>
                <span>Order Date: {{ $order->order_date }}</span>
                <span>Order Number: {{ $order->order_number }}</span>
            </div>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Product Quantity</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderdetails as $detail)
                    <tr>
                        <td>{{ $detail->product_name }}</td>
                        <td>{{ $detail->product_quantity }}</td>
                        <td>{{ $detail->price }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <td>Total Quantity: {{ $order->orderdetails->sum('product_quantity') }}</td>
                    <td>Total Price: {{ $order->orderdetails->sum('price') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="invoice-footer">
            <div class="footer-left">
                <p>Prepared By:</p>
                <p>Name:____________________</p>
                <p>Date:____________________</p>

            </div>
            <div class="footer-right">
                <p>Approved By:</p>
                <p>Name:____________________</p>
                <p>Date:____________________</p>

            </div>

        </div>
    </div>
@endsection

@section('script')
    <script>
        function printInvoice() {
            window.print();
        }
    </script>
@endsection
