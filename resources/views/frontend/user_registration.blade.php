@extends('frontend.layouts.app')

@section('content')

    <section class="pt-4 mb-4">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-6 text-center text-lg-left">
                    <h1 class="fw-600 h4">{{ translate('Create an account.') }}</h1>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb bg-transparent p-0 justify-content-center justify-content-lg-end">
                        <li class="breadcrumb-item opacity-50">
                            <a class="text-reset" href="{{ route('home') }}">{{ translate('Home') }}</a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item">
                            <a class="text-reset"
                                href="{{ route('shops.create') }}">"{{ translate('Create an account.') }}"</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <section class="pt-4 mb-4">
        <div class="container">
            <div class="row">
                <div class="col-xxl-8 col-xl-8 col-md-8 mx-auto">
                    <form id="shop" class="" action="{{ route('register') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @if (!Auth::check())
                            <div class="bg-white rounded shadow-sm mb-4">
                                <div class="fs-15 fw-600 p-3 border-bottom">
                                    {{ translate('Basic Info') }}
                                </div>
                                <div class="p-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Division <span class="text-primary">*</span></label>
                                                <select class="form-control select2" name="country_id" id="division-select">
                                                    <option value="">Select Division</option>
                                                    @foreach (\App\Models\Country::where('status', 1)->get() as $country)
                                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        {{-- District Dropdown --}}
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>District <span class="text-primary">*</span></label>
                                                <select class="form-control select2" name="state_id" id="district-select">
                                                    <option value="">Select District</option>
                                                    @foreach (\App\Models\State::where('status', 1)->get() as $state)
                                                        <option value="{{ $state->id }}"
                                                            data-country="{{ $state->country_id }}">
                                                            {{ $state->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">
                                        {{-- Upazila Dropdown --}}
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Upazila/Thana') }} <span
                                                        class="text-primary">*</span></label>
                                                <select class="form-control select2" name="city_id" id="upazila-select"
                                                    data-live-search="true" required>
                                                    <option value="">{{ translate('Select Upazila') }}</option>
                                                    @foreach (\App\Models\City::where('status', 1)->get() as $city)
                                                        <option value="{{ $city->id }}"
                                                            data-state="{{ $city->state_id }}">
                                                            {{ $city->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                               
                                            </div>
                                        </div>

                                        {{-- Union / Zone Dropdown --}}
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Union/Zone') }} 
                                                    <span
                                                        class="">(Optional)
                                                    </span>
                                                    </label>
                                                <select class="form-control select2" name="zone_id" id="zone-select"
                                                    data-live-search="true">
                                                    <option value="">{{ translate('Select Union') }}</option>
                                                   
                                                </select>
                                            </div>
                                        </div>



                                        <!-- Branch Select -->
                                       <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Branch') }} <span class="text-primary">*</span></label>
                                                <select class="form-control select2" name="branch_id" id="bazar-select"
                                                    data-live-search="true" required>
                                                    <option value="">{{ translate('Select Branch') }}</option>
                                                    
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                    


                                    <div class="form-group">
                                        <label>{{ translate('Address') }} <span class="text-primary">*</span></label>
                                        <textarea name="address" class="form-control mb-3" placeholder="{{ translate('Address') }}" id="address"
                                            cols="10" row="5" required></textarea>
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
                                                <label>{{ translate('Your Name ') }} <span
                                                        class="text-primary">*</span></label>
                                                <input type="text"
                                                    class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                                    value="{{ old('name') }}" placeholder="{{ translate('Name') }}"
                                                    name="name">
                                                @if ($errors->has('name'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('name') }}</strong>
                                                    </span>
                                                @endif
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
                                            <div class="form-group ">
                                                <label>{{ translate('Phone') }} <span
                                                        class="text-primary">*</span></label>
                                                <input type="text" placeholder="{{ translate('Phone') }}"
                                                    id="phone" name="phone" class="form-control" required>
                                                @if ($errors->has('phone'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('phone') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <label>{{ translate('Your Password') }} <span
                                                        class="text-primary">*</span></label>
                                                <input type="password"
                                                    class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                                    placeholder="{{ translate('Password') }}" name="password">
                                                @if ($errors->has('password'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('password') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">

                                            <div class="form-group">
                                                <label>{{ translate('Referral Code') }}</label>
                                                <input type="text" class="form-control"
                                                    placeholder="{{ translate('Referral Code') }}" name="referral_code">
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
                                class="btn btn-primary fw-600">{{ translate('Create Account') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
   
@endsection


@section('script')
    @if (get_setting('google_recaptcha') == 1)
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif

    <script type="text/javascript">
        @if (get_setting('google_recaptcha') == 1)
            // making the CAPTCHA  a required field for form submission
            $(document).ready(function() {
                // alert('helloman');
                $("#reg-form").on("submit", function(evt) {
                    var response = grecaptcha.getResponse();
                    if (response.length == 0) {
                        //reCaptcha not verified
                        alert("please verify you are humann!");
                        evt.preventDefault();
                        return false;
                    }
                    //captcha verified
                    //do the rest of your validations here
                    $("#reg-form").submit();
                });
            });
        @endif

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
            // var currentMask = e.currentTarget.placeholder;

            var country = iti.getSelectedCountryData();
            $('input[name=country_code]').val(country.dialCode);

        });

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

       
    </script>
    


   <script>
        // Districk
        $(document).ready(function() {
            $('#division-select').on('change', function() {
                var selectedDivision = $(this).val();

                $('#district-select option').each(function() {
                    var countryId = $(this).data('country');

                    if (!countryId || countryId == selectedDivision) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });

                $('#district-select').val('');
            });

            $('#division-select').trigger('change');
        });
    </script>


     <script>
        $(document).ready(function() {
            // Upozela
            $('#district-select').on('change', function() {
                var selectedDistrict = $(this).val();

                $('#upazila-select option').each(function() {
                    var stateId = $(this).data('state');

                    if (!stateId || stateId == selectedDistrict) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });

                $('#upazila-select').val('');
            });

            // Optional: initial trigger
            $('#district-select').trigger('change');
        });
    </script>




<script>
    $(document).ready(function () {

        function fetchBranches(upazilaId, zoneId = null) {
            $.ajax({
                url: '{{ route("get.branch") }}',
                type: 'GET',
                data: {
                    upazila_id: upazilaId,
                    zone_id: zoneId
                },
                success: function (response) {
                    // Populate Zone (only if upazila changed)
                    if (!zoneId) {
                        $('#zone-select').empty().append('<option value="">{{ __("Select Union") }}</option>');
                        $.each(response.zone, function (index, zone) {
                            $('#zone-select').append(
                                '<option value="' + zone.id + '">' + zone.name + '</option>'
                            );
                        });
                    }

                    // Populate Branch
                    $('#bazar-select').empty().append('<option value="">{{ __("Select Branch") }}</option>');
                    $.each(response.branch, function (index, branch) {
                        $('#bazar-select').append(
                            '<option value="' + branch.id + '">' + branch.branch_name + '</option>'
                        );
                    });
                },
                error: function () {
                    alert('Error loading zones or branches');
                }
            });
        }

        // When upazila selected
        $('#upazila-select').on('change', function () {
            let upazilaId = $(this).val();
            fetchBranches(upazilaId); // zoneId = null
        });

        // When zone selected
        $('#zone-select').on('change', function () {
            let upazilaId = $('#upazila-select').val();
            let zoneId = $(this).val();
            fetchBranches(upazilaId, zoneId); // call again, this time with zone
        });

    });
</script>




@endsection
