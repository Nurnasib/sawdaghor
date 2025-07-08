@extends('backend.layouts.app')

@section('content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="align-items-center">
            <h1 class="h3">{{ translate('All Agents') }}</h1>
        </div>
    </div>

    <div class="card">
        <form id="sort_customers" action="" method="GET">
            <div class="card-header row gutters-5">
                <!-- Search Input -->
                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <input type="text" class="form-control" id="search" name="search"
                            @isset($sort_search)
                            value="{{ $sort_search }}"
                        @endisset
                            placeholder="{{ translate('Type email or name & Enter') }}">
                    </div>
                </div>
            </div>

            <div class="card-body">
                <table class="table aiz-table mb-0 table-responsive">
                    <thead>
                        <tr>
                            <th><input type="checkbox" class="check-all"></th>
                            <th>{{ translate('Name') }}</th>
                            <th>{{ translate('Email Address') }}</th>
                            <th>{{ translate('Phone') }}</th>
                            <th>{{ translate('Unique Code') }}</th>
                            {{-- <th>{{ translate('Commission') }}</th> --}}
                            <th>{{ translate('Status') }}</th>
                            <th>{{ translate('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            @if ($user)
                                <tr>
                                    <!-- Checkbox -->
                                    <td><input type="checkbox" class="check-one" name="id[]"
                                            value="{{ $user->id }}"></td>

                                    <!-- User Details -->
                                    <td>
                                        @if ($user->banned)
                                            <i class="fa fa-ban text-danger" aria-hidden="true"></i>
                                        @endif
                                        {{ $user->name }}
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->unique_id }}</td>
                                    {{-- <td>{{ distriCommission($user->id) }}</td> --}}




                                    <!-- Status Toggle -->
                                    <td class="text-right">
                                        <label class="aiz-switch aiz-switch-success mb-0">
                                            <input type="checkbox" name="status" value="1"
                                                {{ $user->status ? 'checked' : '' }}
                                                onchange="updateStatus('{{ $user->id }}', this)">
                                            <span></span>
                                        </label>
                                    </td>
                                    <td class="d-flex">
                                        <!-- View Button -->
                                        <button type="button" class="btn btn-info mx-3" data-toggle="modal" data-target="#show-user-modal"
                                                data-trade-license="{{ static_asset($user->Trade_license) }}"
                                                data-tin-certificate="{{ static_asset($user->Tin_certificate) }}"
                                                data-company-banner-image="{{ static_asset($user->company_banner_image) }}"
                                                data-company-owner-image="{{ static_asset($user->company_owner_image) }}"
                                                data-nid-image="{{ static_asset($user->nid_image) }}">
                                            <i class="fa fa-eye"></i> {{ translate('View') }}
                                        </button>

                                        <!-- Download PDF Button -->
                                        <a href="{{ route('agents.agendPay', $user->id) }}" class="btn btn-success mx-3">
                                            <i class="fa fa-file-pdf"></i> {{ translate('Pay') }}
                                        </a>
                                        <a href="{{ route('agents.generatePDF', $user->id) }}" class="btn btn-success mx-3">
                                            <i class="fa fa-file-pdf"></i> {{ translate('Download PDF') }}
                                        </a>
                                        <!-- Edit Button -->
                                        <button type="button" class="btn btn-warning" onclick="editUser('{{ $user->id }}')">
                                            <i class="fa fa-edit"></i> {{ translate('Edit') }}
                                        </button>
                                    </td>



                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="aiz-pagination">
                    {{ $users->appends(request()->input())->links() }}
                </div>
            </div>
        </form>
    </div>

    <!-- Show User Modal -->
    <div class="modal fade" id="edit-user-modal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ translate('Edit User') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editUserForm" method="POST" action="{{ route('users.update') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" id="editUserId">

                        <!-- Form Fields -->
                        <div class="form-group">
                            <label for="editName">{{ translate('Name') }}</label>
                            <input type="text" class="form-control" id="editName" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="editName">{{ translate('Compnay Name') }}</label>
                            <input type="text" class="form-control" id="compnay_name" name="compnay_name" required>
                        </div>

                        <div class="form-group">
                            <label for="editName">{{ translate('Compnay Phone Number') }}</label>
                            <input type="text" class="form-control" id="compnay_phone" name="compnay_phone" required>
                        </div>

                        <div class="form-group">
                            <label for="editDateOfBirth">{{ translate('Date of Birth') }}</label>
                            <input type="date" class="form-control" id="editDateOfBirth" name="Date_of_birth" required>
                        </div>

                        <div class="form-group">
                            <label for="editEmail">{{ translate('Email Address') }}</label>
                            <input type="email" class="form-control" id="editEmail" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="editCompanyName">{{ translate('Company Name') }}</label>
                            <input type="text" class="form-control" id="editCompanyName" name="company_name" required>
                        </div>

                        <div class="form-group">
                            <label for="editCompanyAddress">{{ translate('Company Address') }}</label>
                            <input type="text" class="form-control" id="editCompanyAddress" name="company_address"required>
                        </div>

                        <div class="form-group">
                            <label for="editCompanyBannerImage">{{ translate('Company Banner Image') }}</label>
                            <input type="file" class="form-control" id="editCompanyBannerImage"
                                name="company_banner_image">
                        </div>

                        <div class="form-group">
                            <label for="editCompanyOwnerImage">{{ translate('Company Owner Image') }}</label>
                            <input type="file" class="form-control" id="editCompanyOwnerImage"
                                name="company_owner_image">
                        </div>

                        <div class="form-group">
                            <label for="editNidImage">{{ translate('NID Image') }}</label>
                            <input type="file" class="form-control" id="editNidImage" name="nid_image">
                        </div>

                        <div class="form-group">
                            <label for="editCompanyOwnerPhone">{{ translate('Company Owner Phone') }}</label>
                            <input type="text" class="form-control" id="editCompanyOwnerPhone"
                                name="company_owner_phone" required>
                        </div>

                        <div class="form-group">
                            <label for="editBusinessType">{{ translate('Business Type') }}</label>
                            <input type="text" class="form-control" id="editBusinessType" name="business_type" required>
                        </div>

                        <!-- Password Fields -->
                        <div class="form-group">
                            <label for="editPassword">{{ translate('Password') }}</label>
                            <input type="password" class="form-control" id="editPassword" name="password">
                        </div>

                        <div class="form-group">
                            <label for="editPasswordConfirmation">{{ translate('Confirm Password') }}</label>
                            <input type="password" class="form-control" id="editPasswordConfirmation"
                                name="password_confirmation">
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary">{{ translate('Save changes') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
   <!-- View User Modal -->
<!-- User Details Modal -->
<div class="modal fade" id="show-user-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ translate('Show User') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Display User Details and Images -->
                <div class="form-group">
                    <label>{{ translate('Trade License') }}</label>
                    <a id="trade-license-link" href="#" target="_blank">
                        <img id="trade-license-image" src="" alt="PDF" class="img-fluid rounded shadow-sm" style="height: 100px;">
                    </a>
                    <p id="trade-license-na">{{ translate('N/A') }}</p>
                </div>

                <div class="form-group">
                    <label>{{ translate('TIN Certificate') }}</label>
                    <a id="tin-certificate-link" href="#" target="_blank">
                        <img id="tin-certificate-image" src="" alt="PDF" class="img-fluid rounded shadow-sm" style="height: 100px;">
                    </a>
                    <p id="tin-certificate-na">{{ translate('N/A') }}</p>
                </div>

                <div class="form-group">
                    <label>{{ translate('Company Banner Image') }}</label>
                    <a id="company-banner-link" href="#" target="_blank">
                        <img id="company-banner-image" src="" class="img-fluid rounded shadow-sm" style="height: 100px;">
                    </a>
                    <p id="company-banner-na">{{ translate('N/A') }}</p>
                </div>

                <div class="form-group">
                    <label>{{ translate('Company Owner Image') }}</label>
                    <a id="company-owner-link" href="#" target="_blank">
                        <img id="company-owner-image" src="" class="img-fluid rounded shadow-sm" style="height: 100px;">
                    </a>
                    <p id="company-owner-na">{{ translate('N/A') }}</p>
                </div>

                <div class="form-group">
                    <label>{{ translate('NID Image') }}</label>
                    <a id="nid-link" href="#" target="_blank">
                        <img id="nid-image" src="" class="img-fluid rounded shadow-sm" style="height: 100px;">
                    </a>
                    <p id="nid-na">{{ translate('N/A') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('script')
    <script type="text/javascript">
        function updateStatus(id, el) {
            let status = el.checked;
            $.post('{{ route('customers.status-updates') }}', {
                _token: '{{ csrf_token() }}',
                id: id,
                status: status
            }, function(data) {
                AIZ.plugins.notify('success', data.message);
            }).fail(function(xhr, status, error) {
                AIZ.plugins.notify('danger', xhr.responseJSON.message ||
                '{{ translate('Something went wrong') }}');
            });
        }


        function editUser(id) {
            $.get('{{ route('agents.edit') }}', {
                id: id
            }, function(data) {
                $('#editUserId').val(data.id);
                $('#editName').val(data.name);
                $('#editDateOfBirth').val(data.Date_of_birth);
                $('#editEmail').val(data.email);
                $('#compnay_name').val(data.company_name);
                $('#compnay_phone').val(data.phone);
                $('#editCompanyName').val(data.company_name);
                $('#editCompanyAddress').val(data.company_address);
                $('#editCompanyOwnerPhone').val(data.phone);
                $('#editBusinessType').val(data.business_type);
                $('#edit-user-modal').modal('show');
            }).fail(function(xhr, status, error) {
                AIZ.plugins.notify('danger', xhr.responseJSON.message || error);
            });
        }

        function updateUser() {
            let formData = new FormData($('#editUserForm')[0]);
            $.ajax({
                url: $('#editUserForm').attr('action'),
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(data) {
                    AIZ.plugins.notify('success', data.message);
                    $('#edit-user-modal').modal('hide');
                    location.reload();
                },
                error: function(xhr, status, error) {
                    AIZ.plugins.notify('danger', xhr.responseJSON.message || error);
                }
            });
        }

        $('#show-user-modal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal

    // Get data attributes from the button
    var tradeLicense = button.data('trade-license');
    var tinCertificate = button.data('tin-certificate');
    var companyBanner = button.data('company-banner-image');
    var companyOwner = button.data('company-owner-image');
    var nidImage = button.data('nid-image');

    var modal = $(this);

    // Handle Trade License
    if (tradeLicense) {
        modal.find('#trade-license-link').attr('href', tradeLicense).show();
        modal.find('#trade-license-image').attr('src', '{{ static_asset('PDF_file_icon.svg') }}').show();
        modal.find('#trade-license-na').hide();
    } else {
        modal.find('#trade-license-link').hide();
        modal.find('#trade-license-na').show();
    }

    // Handle TIN Certificate
    if (tinCertificate) {
        modal.find('#tin-certificate-link').attr('href', tinCertificate).show();
        modal.find('#tin-certificate-image').attr('src', '{{ static_asset('PDF_file_icon.svg') }}').show();
        modal.find('#tin-certificate-na').hide();
    } else {
        modal.find('#tin-certificate-link').hide();
        modal.find('#tin-certificate-na').show();
    }

    // Handle Company Banner Image
    if (companyBanner) {
        modal.find('#company-banner-link').attr('href', companyBanner).show();
        modal.find('#company-banner-image').attr('src', companyBanner).show();
        modal.find('#company-banner-na').hide();
    } else {
        modal.find('#company-banner-link').hide();
        modal.find('#company-banner-na').show();
    }

    // Handle Company Owner Image
    if (companyOwner) {
        modal.find('#company-owner-link').attr('href', companyOwner).show();
        modal.find('#company-owner-image').attr('src', companyOwner).show();
        modal.find('#company-owner-na').hide();
    } else {
        modal.find('#company-owner-link').hide();
        modal.find('#company-owner-na').show();
    }

    // Handle NID Image
    if (nidImage) {
        modal.find('#nid-link').attr('href', nidImage).show();
        modal.find('#nid-image').attr('src', nidImage).show();
        modal.find('#nid-na').hide();
    } else {
        modal.find('#nid-link').hide();
        modal.find('#nid-na').show();
    }
});

    </script>
@endsection
