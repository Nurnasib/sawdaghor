@extends(auth()->user()->user_type == 'agent' ? 'backend.agent.layouts.app' : 'backend.layouts.app')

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
                        <th class="text-center">Quantity</th>
                        <th class="text-center">Asking Price</th>
                        <th class="text-center">Product Name</th>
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
                                <td>{{ $agentOrder->price }}</td>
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
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <!-- Buttons extension -->
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>

    <script>
      $(document).ready(function() {
            if ($.fn.DataTable.isDataTable('#systemDatatable')) {
                $('#systemDatatable').DataTable().destroy();
            }
            $('#systemDatatable').DataTable({
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "dom": 'Bfrtip',  // Define the layout of DataTable controls
                "buttons": [
                    'copy',      // Copy to clipboard
                    'excel',     // Export to Excel
                    {
                        extend: 'pdfHtml5',
                        text: 'PDF', // Customize the text of the button
                        title: 'Order Status Report', // Title for the PDF
                        orientation: 'portrait', // Orientation of the PDF
                        pageSize: 'A4', // Size of the PDF page
                        customize: function(doc) {
                            // Customize the PDF document here if needed
                            doc.styles.tableHeader.fontSize = 10;
                            doc.styles.tableBodyEven.fontSize = 8;
                            doc.styles.tableBodyOdd.fontSize = 8;
                        }
                    }
                ]
            });
        });
    </script>
@endsection
