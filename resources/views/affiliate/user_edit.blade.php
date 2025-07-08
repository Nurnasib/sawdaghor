@extends('backend.layouts.app')

@section('content')

<div class="col-lg-8 mx-auto">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{translate('Affiliate User Information')}}</h5>
        </div>

        <form action="{{ route('affiliate.user.update', $affiliate->id) }}" method="POST">
            @csrf
            <!-- <input name="_method" type="hidden" value="PATCH"> -->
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
                    <label class="col-sm-3 col-from-label" for="name">{{translate('Name')}}</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="name" value="{{$affiliate->name}}" placeholder="Name" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="email">{{translate('Email')}}</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="email" value="{{$affiliate->email}}" placeholder="Email">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="phone">{{translate('Phone')}}</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="phone" value="{{$affiliate->phone}}" placeholder="Phone" required readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-from-label" for="password">{{translate('Password')}}</label>
                    <div class="col-sm-9">
                        <input type="password" class="form-control" name="password" placeholder="Password">
                    </div>
                </div>
                @if(auth()->user()->user_type == 'admin')
                    <div class="form-group row">
                        <label class="col-sm-3 col-from-label" for="country">
                            {{translate('Division')}}
                        </label>
                        <div class="col-sm-9">
                            <select class="select2 form-control aiz-selectpicker" name="country_id" data-toggle="select2"
                            data-placeholder="Choose ..." data-live-search="true" onchange="get_states(this.value);">
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}"
                                    @php if($affiliate->country_id == $country->id) echo "selected"; @endphp>
                                    {{ $country->name }}</option>
                            @endforeach
                        </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-3">
                            <label>{{ translate('District')}}</label>
                        </div>
                        <div class="col-md-9">
                            <select class="select2 form-control aiz-selectpicker" name="state_id" data-toggle="select2"
                                data-placeholder="Choose ..." data-live-search="true" onchange="get_city(this.value);">
                            </select>
                        </div>
                    </div>
            
                    <div class="form-group row">
                        <div class="col-md-3">
                            <label>{{ translate('Upazila/Thana')}}</label>
                        </div>
                        <div class="col-md-9">
                            <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="city_id" required onchange="get_branch(this.value);">
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <label>{{ translate('Branch')}}</label>
                        </div>
                        <div class="col-md-9">
                            <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="branch_id">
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
                        <input type="text" placeholder="{{ translate('Bazar Profit') }} %" name="bazar_profit" value="{{$affiliate->affiliate_user->bazar_profit}}"
                            class="form-control" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-from-label">
                        {{ translate('Referral Profit') }} <span
                        class="text-danger">*</span>
                    </label>
                    <div class="col-md-9">
                        <input type="text" placeholder="{{ translate('Referral Profit') }}" name="referral_profit" value="{{$affiliate->affiliate_user->referral_profit}}"
                            class="form-control" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label" for="avatar_original">
                        {{translate('Image')}}
                    </label>
                    <div class="col-md-9">
                        <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="false">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="avatar_original" value="{{ $affiliate->avatar_original }}" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-from-label">{{translate('Address')}}</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="address">{{ $affiliate->address }}</textarea>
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
    {{-- <script type="text/javascript">

		(function($) {
			"use strict";
            $(document).on('change', '[name=country_id]', function() {
                var country_id = $(this).val();
                get_states(country_id);
            });

            $(document).on('change', '[name=state_id]', function() {
                var state_id = $(this).val();
                get_city(state_id);
            });
            
            function get_states(country_id) {
                $('[name="state_id"]').html("");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('get-state')}}",
                    type: 'POST',
                    data: {
                        country_id  : country_id
                    },
                    success: function (response) {
                        var obj = JSON.parse(response);
                        if(obj != '') {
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
                    url: "{{route('get-city')}}",
                    type: 'POST',
                    data: {
                        state_id: state_id
                    },
                    success: function (response) {
                        var obj = JSON.parse(response);
                        if(obj != '') {
                            $('[name="city_id"]').html(obj);
                            AIZ.plugins.bootstrapSelect('refresh');
                        }
                    }
                });
            }
		})(jQuery);
	
    </script> --}}

    <script type="text/javascript">
        function get_states(country_id) {

            $('[name="state"]').html("");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-state') }}",
                type: 'POST',
                data: {
                    country_id: country_id,
                    state_id: "{{ $affiliate->state_id }}"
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
            $('[name="city"]').html("");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-city') }}",
                type: 'POST',
                data: {
                    state_id: state_id,
                    city_id: "{{ $affiliate->city_id }}"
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
                    city_id: city_id,
                    branch_id: "{{ $affiliate->branch_id }}"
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

        get_states("{{ $affiliate->country_id }}");
        get_city("{{ $affiliate->state_id }}");
        get_branch("{{ $affiliate->city_id }}");

    </script>
@endsection
