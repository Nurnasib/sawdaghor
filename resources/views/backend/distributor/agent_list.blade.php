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
            </tr>
        </thead>
        <tbody>
            @foreach($agents as $agent)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $agent->name }}</td>
                <td>{{ $agent->email }}</td>
                <td>{{ $agent->phone }}</td>

                @php
                    $orders = App\Models\AgentOrder::with('orderdetails')->where('agent_id', $agent->id)->get();

                    $totalCommission = $orders->sum(function($order) {
                        return $order->orderdetails->sum('price');
                    });
                @endphp

                <td>{{ $orders->count() }}</td>
                <td>{{ $totalCommission }}</td>

             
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

@endsection

