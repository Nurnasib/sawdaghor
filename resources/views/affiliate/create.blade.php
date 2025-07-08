@extends('backend.layouts.app')

@section('content')

<div class="col-lg-8 mx-auto">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{translate('Affiliate User Information')}}</h5>
        </div>

        <form action="{{ route('affiliate.store_affiliate_user') }}" method="POST">
            @csrf
            <div class="card-body">

				@if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="name">
                        {{translate('Name')}} <span class="text-danger">*</span>
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Name" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="email">
                        {{translate('Email')}}
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="email" placeholder="Email">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="phone">
                        {{translate('Phone')}} <span class="text-danger">*</span>
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="phone" value="{{ old('phone') }}" placeholder="Phone" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="password">
                        {{translate('Password')}} <span class="text-danger">*</span>
                    </label>
                    <div class="col-sm-9">
                        <input type="password" class="form-control" name="password" placeholder="Password" required>
                    </div>
                </div>
                @if(auth()->user()->user_type == 'admin')
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="type">
                            {{translate('Division')}} <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <select class="form-control aiz-selectpicker" data-live-search="true" name="country_id" id="country_id" required onchange="get_states(this.value);">
                                <option value="">{{translate('Select Division')}}</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <label>{{ translate('District')}}<span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-9">
                            <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="state_id" required onchange="get_city(this.value);">

                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <label>{{ translate('Upazila/Thana')}}<span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-9">
                            <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="city_id" required onchange="get_branch(this.value);">

                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <label>{{ translate('Branch')}}<span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-9">
                            <select class="form-control mb-3 aiz-selectpicker"
                            data-live-search="true" name="branch_id">
                        </select>
                        </div>
                    </div>
                @endif
                <div class="form-group row">
                    <label class="col-md-3 col-from-label">
                        {{ translate('Bazar Profit') }} % <span
                        class="text-danger">*</span>
                    </label>
                    <div class="col-md-9">
                        <input type="text" placeholder="{{ translate('Bazar Profit') }} %" name="bazar_profit"
                            class="form-control" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-from-label">
                        {{ translate('Referral Profit') }} <span
                        class="text-danger">*</span>
                    </label>
                    <div class="col-md-9">
                        <input type="text" placeholder="{{ translate('Referral Profit') }}" name="referral_profit"
                            class="form-control" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label" for="signinSrEmail">
                        {{translate('Image')}}
                    </label>
                    <div class="col-md-9">
                        <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="false">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="avatar_original" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-from-label">{{translate('Address')}}</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="address"></textarea>
                    </div>
                </div>

                <div class="form-group mb-3 text-right">
                    <button type="submit" class="btn btn-primary">{{translate('Save')}}</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@section('script')

    <script>

        function get_states(country_id) {
            $('[name="state_id"]').html("");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-state') }}",
                type: 'POST',
                data: {
                    country_id: country_id
                },
                success: function(response) {
                    var obj = JSON.parse(response);
                    if (obj != '') {
                        $('[name="state_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }
            });
        }

        function get_city(state_id) {
            $('[name="city_id"]').html("");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-city') }}",
                type: 'POST',
                data: {
                    state_id: state_id
                },
                success: function(response) {
                    var obj = JSON.parse(response);
                    if (obj != '') {
                        $('[name="city_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }
            });
        }

        function get_branch(city_id) {
            $('[name="branch_id"]').html("");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-branch') }}",
                type: 'POST',
                data: {
                    city_id: city_id
                },
                success: function(response) {
                    var obj = JSON.parse(response);
                    if (obj != '') {
                        $('[name="branch_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }
            });
        }

    </script>
@endsection
