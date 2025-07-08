<table id="systemDatatable" class="display table table-bordered table-striped table-hover">

    <tbody id="paymentTableBody">
        @if($payments->isNotEmpty())
            @foreach ($payments as $pay)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ date("d-m-Y", strtotime($pay->created_at)) }}</td>
                    <td>{{ $pay->amount }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="3" class="text-center">No payments found with this date range</td>
            </tr>
        @endif
    </tbody>
</table>
