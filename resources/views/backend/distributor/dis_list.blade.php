@extends('backend.Distributor.layouts.app')

@section('content')
<div class="container mt-5">
    <!-- Table for Agents -->
    <table class="table table-striped table-bordered" id="systemDatatable">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Agent Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Total Order</th>
                <th>Total Price</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($distributor as $value)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $value->name }}</td>
                <td>{{ $value->email }}</td>
                <td>{{ $value->phone }}</td>

                @php
                    $orders = App\Models\AgentOrder::with('orderdetails')->where('agent_id', $value->id)->get();

                    $totalCommission = $orders->sum(function($order) {
                        return $order->orderdetails->sum('price');
                    });
                @endphp

                <td>{{ $orders->count() }}</td>
                <td>{{ $totalCommission }}</td>

                <td class="text-right">
                    <label class="aiz-switch aiz-switch-success mb-0">
                        <input type="checkbox" name="status" value="1" {{ $value->status ? 'checked' : '' }} onchange="updateStatus('{{ $value->id }}', this)">
                        <span></span>
                    </label>
                    <!-- Other action buttons like Ban, Unban, Delete -->
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


@endsection

@section('script')

<script type="text/javascript">
    function updateStatus(id, el) {
        let status = el.checked;
        $.post('{{ route('customers.status-updates') }}', {_token: '{{ csrf_token() }}', id: id, status: status}, function(data){
            AIZ.plugins.notify('success', data.message);
        }).fail(function(xhr, status, error) {
            AIZ.plugins.notify('danger', xhr.responseJSON.message || '{{ translate('Something went wrong') }}');
        });
    }

    $(document).on("change", ".check-all", function() {
        $('.check-one:checkbox').prop('checked', this.checked);
    });

    function confirm_ban(url) {
        $('#confirm-ban').modal('show', {backdrop: 'static'});
        document.getElementById('confirmation').setAttribute('href', url);
    }

    function confirm_unban(url) {
        $('#confirm-unban').modal('show', {backdrop: 'static'});
        document.getElementById('confirmationunban').setAttribute('href', url);
    }

    function bulk_delete() {
        let data = new FormData($('#sort_customers')[0]);
        $.post('{{ route('bulk-customer-delete') }}', data, function(response) {
            if (response == 1) {
                location.reload();
            }
        });
    }
</script>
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

