@extends('backend.layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{ translate('Merchant Information') }}</h5>
                </div>

                <form class="form-horizontal" action="{{ route('branches.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label"
                                for="branch_name">{{ translate('Merchant Name') }}</label>
                            <div class="col-sm-9">
                                <input type="text" placeholder="{{ translate('Merchant Name') }}" id="branch_name"
                                    name="branch_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label"
                                for="name">{{ translate('Name (Entrepreneur)') }}</label>
                            <div class="col-sm-9">
                                <input type="text" placeholder="{{ translate('Name') }}" id="name" name="name"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label" for="email">{{ translate('Email') }}</label>
                            <div class="col-sm-9">
                                <input type="text" placeholder="{{ translate('Email') }}" id="email" name="email"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label" for="mobile">{{ translate('Phone') }}</label>
                            <div class="col-sm-9">
                                <input type="text" placeholder="{{ translate('Phone') }}" id="mobile" name="mobile"
                                    class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label" for="country">{{ translate('Division') }}</label>
                            <div class="col-sm-9">
                                <select class="select2 form-control aiz-selectpicker" name="country_id"
                                    data-toggle="select2" data-placeholder="Choose ..." data-live-search="true"
                                    onchange="get_states(this.value);">
                                    <option selected value="{{ translate('Select Division') }}">
                                        {{ translate('Select Division') }}</option>
                                    @foreach (\App\Models\Country::where('status', 1)->get() as $country)
                                        <option value="{{ $country->id }}">
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label" for="state">{{ translate('District') }}</label>
                            <div class="col-sm-9">
                                <select class="select2 form-control aiz-selectpicker" name="state_id" data-toggle="select2"
                                    data-placeholder="Choose ..." data-live-search="true" onchange="get_city(this.value);">
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label" for="City">{{ translate('Upazila/Thana') }}</label>
                            <div class="col-sm-9">
                                <select class="form-control mb-3 aiz-selectpicker"  data-toggle="select2"
                                data-placeholder="Choose ..." data-live-search="true" onchange="get_zone(this.value);" name="city_id"
                                    required>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label" for="Zone">{{ translate('Union/Zone') }}</label>
                            <div class="col-sm-9">
                                <select class="form-control mb-3 aiz-selectpicker"  data-toggle="select2"
                                data-placeholder="Choose ..." data-live-search="true" onchange="get_branch(this.value);" name="zone_id"
                                    required>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row" >
                            <label class="col-sm-3 col-from-label" for="Zone">{{ translate('Branch') }}</label>
                            <div class="col-sm-9">
                                <select class="form-control mb-3 aiz-selectpicker" data-live-search="true" name="branch_id"
                                    required>
                                </select>
                            </div>
                        </div>

                        
                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label" for="commission">{{ translate('Commission') }} %</label>
                            <div class="col-sm-9">
                                <input type="text" placeholder="{{ translate('Commission') }}" id="commission"
                                    name="commission" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label"
                                for="delivery_fee">{{ translate('Delivery Fee ') }}</label>
                            <div class="col-sm-9">
                                <input type="text" placeholder="{{ translate('Delivery Fee ') }}" id="delivery_fee"
                                    name="delivery_fee" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label" for="address">{{ translate('Address') }}</label>
                            <div class="col-sm-9">
                                <textarea name="address" id="address" rows="5" placeholder="{{ translate('Address') }}"
                                    class="form-control" required></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-from-label" for="password">{{ translate('Password') }}</label>
                            <div class="col-sm-9">
                                <input type="password" placeholder="{{ translate('Password') }}" id="password"
                                    name="password" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group row" hidden>
                            <label class="col-sm-3 col-from-label" for="name">{{ translate('Role') }}</label>
                            <div class="col-sm-9">
                                <select name="role_id" required class="form-control aiz-selectpicker" hidden>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}"
                                            {{ $role->name == 'branch' ? 'selected' : '' }}> {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-0 text-right">
                            <button type="submit" class="btn btn-sm btn-primary">{{ translate('Save') }}</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script type="text/javascript">
        @if (get_setting('google_recaptcha') == 1)
            $(document).ready(function () {
                $("#reg-form").on("submit", function (evt) {
                    var response = grecaptcha.getResponse();
                    if (response.length == 0) {
                        // Recaptcha not verified
                        alert("Please verify you are human!");
                        evt.preventDefault();
                        return false;
                    }
                    // Recaptcha verified
                    return true;
                });
            });
        @endif

        let isPhoneShown = true;
        const countryData = window.intlTelInputGlobals.getCountryData(),
            input = document.querySelector("#phone-code");

        // Adjust dial code for Bangladesh
        countryData.forEach((country) => {
            if (country.iso2 === 'bd') {
                country.dialCode = '88';
            }
        });

        const iti = intlTelInput(input, {
            separateDialCode: true,
            utilsScript: "{{ static_asset('assets/js/intlTelutils.js') }}?1590403638580",
            onlyCountries: @php
                echo json_encode(\App\Models\Country::where('status', 1)->pluck('code')->toArray());
            @endphp,
            customPlaceholder: function (selectedCountryPlaceholder, selectedCountryData) {
                return selectedCountryData.iso2 === 'bd' ? "01xxxxxxxxx" : selectedCountryPlaceholder;
            },
        });

        const updateCountryCode = () => {
            if (iti) {
                const country = iti.getSelectedCountryData();
                $('input[name=country_code]').val(country.dialCode);
            }
        };

        updateCountryCode();

        input.addEventListener("countrychange", updateCountryCode);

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


        function get_branch(zone_id) {
            console.log("Selected Zone ID: ", zone_id);

            $('[name="branch_id"]').html('<option value="">{{ translate("Loading...") }}</option>');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('get-branch') }}",
                type: 'POST',
                data: { zone_id },
                success: function (response) {
                    const branch = JSON.parse(response);
                    if (branch) {
                        $('[name="branch_id"]').html(branch);
                        $('[name="branch_id"]').attr('required', true);
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                },
                error: function (xhr) {
                    console.error("Error fetching branch:", xhr);
                    alert("An error occurred while fetching branch. Please try again.");
                }
            });
        }

        
         
        
    </script>

@endsection
