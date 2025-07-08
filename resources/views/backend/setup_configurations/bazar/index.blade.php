@extends('backend.layouts.app')

@section('content')
    <style>
        /* Toggle Switch Styles */
        .switch {
            position: relative;
            display: inline-block;
            width: 34px;
            height: 20px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: '';
            height: 14px;
            width: 14px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #4caf50;
        }

        input:checked+.slider:before {
            transform: translateX(14px);
        }
    </style>
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{ translate('All Bazaars') }}</h1>
            </div>
            <div class="col-md-6 text-md-right">
                <a href="{{ route('bazars.create') }}" class="btn btn-primary">
                    <span>{{ translate('Add New Bazar') }}</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header row gutters-5">
                    <div class="col text-center text-md-left">
                        <h5 class="mb-md-0 h6">{{ translate('Bazaars') }}</h5>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table aiz-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ translate('Bazar Name') }}</th>
                                <th>{{ translate('Divison Name') }}</th>
                                <th>{{ translate('District Name') }}</th>
                                <th>{{ translate('Upozilla/Thana Name') }}</th>
                                <th>{{ translate('Union/Sector Name') }}</th>
                                <th>{{ translate('Status') }}</th>
                                <th style="text-align: right;">{{ translate('Options') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bazaars as $key => $bazar)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $bazar->bazar_name }}</td>
                                    <td>{{ $bazar->country->name ?? null }}</td>
                                    <td>{{ $bazar->state->name ?? null }}</td>
                                    <td>{{ $bazar->city->name ?? null }}</td>
                                    <td>{{ $bazar->zone->name ?? null }}</td>
                                    <td>
                                        @if(auth()->user()->user_type === 'admin')
                                            <label class="switch">
                                                <input type="checkbox" class="status-toggle"
                                                    data-url="{{ route('bazars.status', $bazar->id) }}"
                                                    data-id="{{ $bazar->id }}" {{ $bazar->status == 1 ? 'checked' : '' }}>
                                                <span class="slider round"></span>
                                            </label>
                                        @else
                                            <span>{{ $bazar->status == 1 ? 'Active' : 'Inactive' }}</span> 
                                        @endif
                                    </td>

                                    <td style="text-align: right;">
                                        <!-- Edit Button -->
                                        <a class="btn btn-soft-primary btn-icon btn-circle btn-sm"
                                            href="{{ route('bazars.edit', $bazar->id) }}" title="{{ translate('Edit') }}">
                                            <i class="las la-edit"></i>
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('bazars.destroy', $bazar->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-soft-danger btn-icon btn-circle btn-sm"
                                                title="{{ translate('Delete') }}">
                                                <i class="las la-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection


@section('modal')
    @include('modals.delete_modal')
@endsection
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).on('change', '.status-toggle', function() {
        var bazarId = $(this).data('id');
        var status = $(this).is(':checked') ? 1 : 0;
        var url = $(this).data('url');

        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                if (response.status == 'success') {
                    // Display success message
                    alert(response.message); // You can replace this with a custom message box
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('An error occurred while updating the status!');
            }
        });
    });
</script>
