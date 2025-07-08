@extends('backend.layouts.app')

@section('content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">{{ translate('Edit Union') }}</h1>
            </div>
            <div class="col-md-6 text-md-right">
                <a href="{{ route('bazars.index') }}" class="btn btn-primary">
                    <span>{{ translate('Back') }}</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Union Information') }}</h5>
                </div>

                <form action="{{ route('bazars.update', $zone->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <!-- Name Field -->
                        <div class="form-group">
                            <label>{{ translate('Bazar Name') }}</label>
                            <input type="text" name="bazar_name" class="form-control" placeholder="{{ translate('Bazar Name') }}" value="{{ old('bazar_name', $zone->bazar_name) }}">
                            @error('bazar_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Division Field -->
                        <div class="form-group">
                            <label>{{ translate('Division') }} <span class="text-primary">*</span></label>
                            <select class="select2 form-control aiz-selectpicker" name="country_id" data-toggle="select2" data-placeholder="{{ translate('Choose ...') }}" onchange="get_states(this.value);" required>
                                <option value="">{{ translate('Select Division') }}</option>
                                @foreach (\App\Models\Country::where('status', 1)->get() as $country)
                                    <option value="{{ $country->id }}" {{ $country->id == $zone->country_id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- District Field -->
                        <div class="form-group">
                            <label>{{ translate('District') }} <span class="text-primary">*</span></label>
                            <select class="select2 form-control aiz-selectpicker" name="state_id" data-toggle="select2" data-placeholder="{{ translate('Choose ...') }}" onchange="get_city(this.value);" required>
                                <option value="">{{ translate('Select District') }}</option>
                                @foreach (\App\Models\State::where('country_id', $zone->country_id)->get() as $state)
                                    <option value="{{ $state->id }}" {{ $state->id == $zone->state_id ? 'selected' : '' }}>
                                        {{ $state->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('state_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Upazila Field -->
                        <div class="form-group">
                            <label>{{ translate('Upazila/Thana') }} <span class="text-primary">*</span></label>
                            <select class="select2 form-control aiz-selectpicker" name="city_id" data-toggle="select2" data-placeholder="{{ translate('Choose ...') }}" required onchange="get_zone(this.value);">
                                <option value="">{{ translate('Select Upazila') }}</option>
                                @foreach (\App\Models\City::where('state_id', $zone->state_id)->get() as $city)
                                    <option value="{{ $city->id }}" {{ $city->id == $zone->city_id ? 'selected' : '' }}>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Union Field -->
                        <div class="form-group">
                            <label>{{ translate('Union') }} <span class="text-primary">*</span></label>
                            <select class="select2 form-control aiz-selectpicker" name="zone_id" data-toggle="select2" data-placeholder="{{ translate('Choose Union') }}" required>
                                <option value="">{{ translate('Select Union') }}</option>
                                @foreach (\App\Models\Zone::where('upozilla_id', $zone->city_id)->get() as $zoneOption)
                                    <option value="{{ $zoneOption->id }}" {{ $zoneOption->id == $zone->zone_id ? 'selected' : '' }}>
                                        {{ $zoneOption->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('zone_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group mb-3 text-right">
                            <button type="submit" class="btn btn-primary">{{ translate('Submit') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        // Fetch states based on selected country
        function get_states(country_id) {
            $('[name="state_id"]').html('<option value="">{{ translate("Loading...") }}</option>');  // Show loading text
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
                    if (obj) {
                        $('[name="state_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    } else {
                        $('[name="state_id"]').html('<option value="">{{ translate("No states found") }}</option>');
                    }
                },
                error: function(xhr) {
                    $('[name="state_id"]').html('<option value="">{{ translate("Error loading states") }}</option>');
                    console.error("Error fetching states:", xhr);
                    alert("An error occurred while fetching states. Please try again.");
                }
            });
        }

        // Fetch cities based on selected state
        function get_city(state_id) {
            $('[name="city_id"]').html('<option value="">{{ translate("Loading...") }}</option>');  // Show loading text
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
                    if (obj) {
                        $('[name="city_id"]').html(obj);
                        AIZ.plugins.bootstrapSelect('refresh');
                    } else {
                        $('[name="city_id"]').html('<option value="">{{ translate("No cities found") }}</option>');
                    }
                },
                error: function(xhr) {
                    $('[name="city_id"]').html('<option value="">{{ translate("Error loading cities") }}</option>');
                    console.error("Error fetching cities:", xhr);
                    alert("An error occurred while fetching cities. Please try again.");
                }
            });
        }

        // Fetch zones based on selected city
        function get_zone(city_id) {
            $('[name="zone_id"]').html('<option value="">{{ translate("Loading...") }}</option>');  // Show loading text
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-zone') }}",
                type: 'POST',
                data: {
                    city_id: city_id
                },
                success: function(response) {
                    const zones = JSON.parse(response);
                    if (zones) {
                        $('[name="zone_id"]').html(zones);
                        AIZ.plugins.bootstrapSelect('refresh');
                    } else {
                        $('[name="zone_id"]').html('<option value="">{{ translate("No zones found") }}</option>');
                    }
                },
                error: function(xhr) {
                    $('[name="zone_id"]').html('<option value="">{{ translate("Error loading zones") }}</option>');
                    console.error("Error fetching zones:", xhr);
                    alert("An error occurred while fetching zones. Please try again.");
                }
            });
        }

        // Select2 Initialization
        $(document).ready(function() {
            AIZ.plugins.bootstrapSelect('refresh');
        });
    </script>
@endsection
