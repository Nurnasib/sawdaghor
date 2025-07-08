@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('All Distributors') }}</h1>
        </div>
        @can('add_distributor')
            {{-- <div class="col-md-6 text-md-right">
                <a href="{{ route('distributors.create') }}" class="btn btn-circle btn-info">
                    <span>{{ translate('Add New Distributor') }}</span>
                </a>
            </div> --}}
        @endcan
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">{{ translate('Distributors') }}</h5>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th>{{ translate('Unique ID') }}</th>
                    <th>{{ translate('Company Name') }}</th>
                    <th>{{ translate('Company Address') }}</th>
                    <th>{{ translate('Company Phone') }}</th>
                    <th>{{ translate('Business Type') }}</th>
                    <th>{{ translate('Trade License') }}</th>
                    <th>{{ translate('TIN Certificate') }}</th>
                    <th>{{ translate('Banner Image') }}</th>
                    <th>{{ translate('Owner Image') }}</th>
                    <th>{{ translate('NID Image') }}</th>
                    <th width="%">{{ translate('Status') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($distributors as $key => $distributor)

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $distributor->unique_id }}</td>
                        <td>{{ $distributor->company_name }}</td>
                        <td>{{ $distributor->company_address }}</td>
                        <td>{{ $distributor->phone }}</td>
                        <td>{{ $distributor->business_type }}</td>
                        <td>
                            @if($distributor->Trade_license)
                                <img src="{{ static_asset($distributor->Trade_license) }}" alt="Trade License" class="" width="50" height="50">
                            @else
                                <span>{{ translate('No Image') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($distributor->Tin_certificate)
                                <img src="{{ static_asset($distributor->Tin_certificate) }}" alt="TIN Certificate" class="" width="50" height="50">
                            @else
                                <span>{{ translate('No Image') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($distributor->banner_image)
                                <img src="{{ static_asset($distributor->banner_image) }}" alt="Banner Image" class="" width="50" height="50">
                            @else
                                <span>{{ translate('No Image') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($distributor->owner_image)
                                <img src="{{ static_asset($distributor->owner_image) }}" alt="Owner Image" class="img-" width="50" height="50">
                            @else
                                <span>{{ translate('No Image') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($distributor->nid_image)
                                <img src="{{ static_asset($distributor->nid_image) }}" alt="NID Image" class="img-" width="50" height="50">
                            @else
                                <span>{{ translate('No Image') }}</span>
                            @endif
                        </td>
                        <td>
                            <label class="aiz-switch aiz-switch-success mb-0">
                                <input onchange="update_approved(this)" value="{{ $distributor->id }}" type="checkbox" <?php if ($distributor->status == 1) echo "checked"; ?> >
                                <span class="slider round"></span>
                            </label>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{-- <div class="aiz-pagination">
            {{ $distributors->appends(request()->input())->links() }}
        </div> --}}
    </div>
</div>

@endsection


@section('script')
<script type="text/javascript">
    function update_approved(element) {
        var status = $(element).is(':checked') ? 1 : 0;
        var distributor_id = $(element).val();

        $.ajax({
            url: '{{ route('distributor.status.update') }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: distributor_id,
                status: status
            },
            success: function(response) {
                if (response.status === 'success') {
                    toastr.success('{{ translate('Status updated successfully') }}');
                } else {
                    toastr.error('{{ translate('Failed to update status') }}');
                    // Revert the checkbox to its previous state if update fails
                    $(element).prop('checked', !status);
                }
            },
            error: function(xhr, status, error) {
                // Handle unexpected errors
                toastr.error('{{ translate('Something went wrong') }}');
                $(element).prop('checked', !status);
            }
        });
    }
</script>
@endsection
