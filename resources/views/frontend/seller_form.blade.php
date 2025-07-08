@extends('frontend.layouts.app')

@section('content')
    <section class="pt-4 mb-4">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-6 text-center text-lg-left">
                    <h1 class="fw-600 h4">{{ translate('Register your shop') }}</h1>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb bg-transparent p-0 justify-content-center justify-content-lg-end">
                        <li class="breadcrumb-item opacity-50">
                            <a class="text-reset" href="{{ route('home') }}">{{ translate('Home') }}</a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item">
                            <a class="text-reset"
                                href="{{ route('shops.create') }}">"{{ translate('Register your shop') }}"</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-4 mb-4">
        <div class="container">
            <div class="row">
                <div class="col-xxl-8 col-xl-8 col-md-8 mx-auto">
                    <form id="shop" action="{{ route('shops.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if (!Auth::check())
                            <div class="bg-white rounded shadow-sm mb-4">
                                <div class="fs-15 fw-600 p-3 border-bottom">
                                    {{ translate('Basic Info') }}
                                </div>
                                <div class="p-3">
                                    <!-- Division and District -->
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="country">{{ translate('Division') }}</label>
                                            <select class="select2 form-control aiz-selectpicker" name="country_id"
                                                data-toggle="select2" data-placeholder="Choose ..." data-live-search="true"
                                                onchange="get_states(this.value);">
                                                <option selected value="{{ translate('Select Division') }}">
                                                    {{ translate('Select Division') }}
                                                </option>
                                                @foreach (\App\Models\Country::where('status', 1)->get() as $country)
                                                    <option value="{{ $country->id }}">
                                                        {{ $country->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="state">{{ translate('District') }}</label>
                                            <select class="select2 form-control aiz-selectpicker" name="state_id" data-toggle="select2"
                                                data-placeholder="Choose ..." data-live-search="true" onchange="get_city(this.value);">
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Upazila/Thana and Union -->
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="city">{{ translate('Upazila/Thana') }}</label>
                                            <select class="form-control mb-3 aiz-selectpicker" data-toggle="select2"
                                                data-placeholder="Choose ..." data-live-search="true" onchange="get_zone(this.value);" name="city_id"
                                                required>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="zone">{{ translate('Union/Zone') }}</label>
                                            <select class="form-control mb-3 aiz-selectpicker" data-toggle="select2"
                                                data-placeholder="Choose ..." data-live-search="true" onchange="get_bazar(this.value);" name="zone_id"
                                                required>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Bazar and Shop Group -->
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="bazar">{{ translate('Bazar') }}</label>
                                            <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="bazar_id"
                                                required>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="shop-group">{{ translate('Shop Group') }}</label>
                                            <select class="form-control mb-3 aiz-selectpicker" data-live-search="true"
                                                name="shop_category_id" required>
                                                @foreach ($shops as $shop)
                                                    <option value="{{ $shop->id }}">{{ $shop->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label for="address">{{ translate('Address') }}</label>
                                            <textarea name="address" class="form-control mb-3" placeholder="{{ translate('Address') }}" id="address"
                                                cols="10" rows="3" required></textarea>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="bg-white rounded shadow-sm mb-3">
                                <div class="fs-15 fw-600 p-3 border-bottom">
                                    {{ translate('Personal Info') }}
                                </div>
                                <div class="p-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Your Name') }} <span
                                                        class="text-primary">*</span></label>
                                                <input type="text"
                                                    class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                                    value="{{ old('name') }}" placeholder="{{ translate('Name') }}"
                                                    name="name">
                                            </div>

                                            <div class="form-group">
                                                <label>{{ translate('Shop Name') }} <span
                                                        class="text-primary">*</span></label>
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Shop Name') }}" name="shop_name" required>
                                            </div>

                                            <div class="form-group">
                                                <label>{{ translate('Repeat Password') }} <span
                                                        class="text-primary">*</span></label>
                                                <input type="password" class="form-control"
                                                    placeholder="{{ translate('Confirm Password') }}"
                                                    name="password_confirmation">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Phone') }} <span
                                                        class="text-primary">*</span></label>
                                                <input type="text" placeholder="{{ translate('Phone') }}"
                                                    id="mobile" name="mobile" class="form-control" required>
                                            </div>

                                            <div class="form-group">
                                                <label>{{ translate('Your Password') }} <span
                                                        class="text-primary">*</span></label>
                                                <input type="password"
                                                    class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                                    placeholder="{{ translate('Password') }}" name="password">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if (get_setting('google_recaptcha') == 1)
                            <div class="form-group mt-2 mx-auto row">
                                <div class="g-recaptcha" data-sitekey="{{ env('CAPTCHA_KEY') }}"></div>
                            </div>
                        @endif

                        <div class="text-right">
                            <button type="submit"
                                class="btn btn-primary fw-600">{{ translate('Register Your Shop') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </section>
@endsection
@section('script')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script type="text/javascript">
        // Making CAPTCHA a required field for form submission
        $(document).ready(function() {
            $("#shop").on("submit", function(evt) {
                var response = grecaptcha.getResponse();
                if (response.length == 0) {
                    // ReCaptcha not verified
                    alert("Please verify you are human!");
                    evt.preventDefault();
                    return false;
                }
                // CAPTCHA verified
                // Continue with other validations here
                $("#reg-form").submit();
            });
        });

        // Phone input configuration using intlTelInput
        var isPhoneShown = true,
            countryData = window.intlTelInputGlobals.getCountryData(),
            input = document.querySelector("#phone-code");

        for (var i = 0; i < countryData.length; i++) {
            var country = countryData[i];
            if (country.iso2 == 'bd') {
                country.dialCode = '88';
            }
        }

        var iti = intlTelInput(input, {
            separateDialCode: true,
            utilsScript: "{{ static_asset('assets/js/intlTelutils.js') }}?1590403638580",
            onlyCountries: @php
                echo json_encode(\App\Models\Country::where('status', 1)->pluck('code')->toArray());
            @endphp,
            customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                if (selectedCountryData.iso2 == 'bd') {
                    return "01xxxxxxxxx";
                }
                return selectedCountryPlaceholder;
            }
        });

        var country = iti.getSelectedCountryData();
        $('input[name=country_code]').val(country.dialCode);

        input.addEventListener("countrychange", function(e) {
            var country = iti.getSelectedCountryData();
            $('input[name=country_code]').val(country.dialCode);
        });

        // Toggle between phone and email fields
        function toggleEmailPhone(el) {
            if (isPhoneShown) {
                $('.phone-form-group').addClass('d-none');
                $('.email-form-group').removeClass('d-none');
                isPhoneShown = false;
                $(el).html('{{ translate('Use Phone Instead') }}');
            } else {
                $('.phone-form-group').removeClass('d-none');
                $('.email-form-group').addClass('d-none');
                isPhoneShown = true;
                $(el).html('{{ translate('Use Email Instead') }}');
            }
        }
        function get_states(country_id) {
            $('[name="state_id"]').html('<option value="">{{ translate("Loading...") }}</option>');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-state') }}",
                type: 'POST',
                data: { country_id },
                success: function (response) {
                    const states = JSON.parse(response);
                    if (states) {
                        $('[name="state_id"]').html(states);
                        $('[name="state_id"]').attr('required', true);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                },
                error: function (xhr) {
                    console.error("Error fetching states:", xhr);
                    alert("An error occurred while fetching states. Please try again.");
                }
            });
        }

        function get_city(state_id) {
            $('[name="city_id"]').html('<option value="">{{ translate("Loading...") }}</option>');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-city') }}",
                type: 'POST',
                data: { state_id },
                success: function (response) {
                    const cities = JSON.parse(response);
                    if (cities) {
                        $('[name="city_id"]').html(cities);
                        $('[name="city_id"]').attr('required', true);
                        AIZ.plugins.bootstrapSelect('refresh');

                        $('[name="city_id"]').on('change', function () {
                            const city_id = $(this).val();
                            get_zone(city_id);
                        });
                    }
                },
                error: function (xhr) {
                    console.error("Error fetching cities:", xhr);
                    alert("An error occurred while fetching cities. Please try again.");
                }
            });
        }

        function get_zone(city_id) {
            console.log("Selected City ID: ", city_id); // Debugging line

            $('[name="zone_id"]').html('<option value="">{{ translate("Loading...") }}</option>');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-zone') }}",
                type: 'POST',
                data: { city_id },
                success: function (response) {
                    console.log("Zones Response: ", response); // Debugging line
                    const zones = JSON.parse(response);
                    if (zones) {
                        $('[name="zone_id"]').html(zones);
                        $('[name="zone_id"]').attr('required', true);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                },
                error: function (xhr) {
                    console.error("Error fetching zones:", xhr);
                    alert("An error occurred while fetching zones. Please try again.");
                }
            });
        }

        function get_bazar(zone_id) {
            console.log("Selected Zone ID: ", zone_id);

            $('[name="bazar_id"]').html('<option value="">{{ translate("Loading...") }}</option>');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-bazar') }}",
                type: 'POST',
                data: { zone_id },
                success: function (response) {
                    const bazars = JSON.parse(response);
                    if (bazars) {
                        $('[name="bazar_id"]').html(bazars);
                        $('[name="bazar_id"]').attr('required', true);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                },
                error: function (xhr) {
                    console.error("Error fetching bazar:", xhr);
                    alert("An error occurred while fetching bazar. Please try again.");
                }
            });
        }
    </script>
@endsection
