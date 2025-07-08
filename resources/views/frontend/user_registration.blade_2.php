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
                                                    data-live-search="true" required>
                                                    <option value="">{{ translate('Select Union') }}</option>
                                                    @foreach (\App\Models\Zone::where('status', 1)->get() as $zone)
                                                        <option value="{{ $zone->id }}"
                                                            data-city="{{ $zone->upozilla_id }}">
                                                            {{ $zone->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        {{-- Bazar Dropdown --}}
                                        <!-- <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Bazar') }} <span class="text-primary">*</span></label>
                                                <select class="form-control select2" name="bazar_id" id="bazar-select"
                                                    data-live-search="true" required>
                                                    <option value="">{{ translate('Select Bazar') }}</option>
                                                    @foreach (\App\Models\Bazar::where('status', 1)->get() as $bazar)
                                                        <option value="{{ $bazar->id }}"
                                                            data-zone="{{ $bazar->zone_id }}">
                                                            {{ $bazar->bazar_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div> -->


                                      {{-- Branch Dropdown --}}
                                       <div class="col-md-6">
                                            <div class="form-group">
                                                <label>{{ translate('Branch') }} <span class="text-primary">*</span></label>
                                                <select class="form-control select2" name="branch_id" id="bazar-select"
                                                    data-live-search="true" required>
                                                    <option value="">{{ translate('Select Branch') }}</option>
                                                    @foreach (\App\Models\Branch::all() as $branch)
                                                        <option value="{{ $branch->id }}">
                                                            {{ $branch->branch_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>




                                        <div class="col-md-6 d-none">
                                            <div class="form-group">
                                                <label>{{ translate('Branch Name') }} <span
                                                        class="text-primary">*</span></label>
                                                <select class="form-control mb-3 aiz-selectpicker" data-live-search="true"
                                                    name="branch_id">
                                                </select>
                                                @if ($errors->has('branch_id'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('branch_id') }}</strong>
                                                    </span>
                                                @endif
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
    <!-- <section class="gry-bg py-4">
                                                            <div class="profile">
                                                                <div class="container">
                                                                    <div class="row">
                                                                        <div class="col-xxl-8 col-xl-8 col-lg-8 col-md-8 mx-auto">
                                                                            <div class="card">
                                                                                <div class="text-center pt-4">
                                                                                    <h1 class="h4 fw-600">
                                                                                        {{ translate('Create an account.') }}
                                                                                    </h1>
                                                                                </div>
                                                                                <div class="px-4 py-3 py-lg-4">
                                                                                    <div class="">
                                                                                        <form id="reg-form" class="form-default" role="form"
                                                                                            action="{{ route('register') }}" method="POST">
                                                                                            @csrf
                                                                                            <div class="row">
                                                                                                <div class="col-xxl-6 col-xl-5 col-lg-6 col-md-6 mx-auto">
                                                                                                    <div class="form-group">
                                                                                                        <label for="country">{{ translate('Full Name') }}<span
                                                                                                                class="text-primary">*</span></label>
                                                                                                        <input type="text"
                                                                                                            class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                                                                                            value="{{ old('name') }}"
                                                                                                            placeholder="{{ translate('Full Name') }}" name="name">
                                                                                                        @if ($errors->has('name'))
    <span class="invalid-feedback" role="alert">
                                                                                                                <strong>{{ $errors->first('name') }}</strong>
                                                                                                            </span>
    @endif
                                                                                                    </div>

                                                                                                    <div class="form-group">
                                                                                                        <label for="country">{{ translate('Division') }}<span
                                                                                                                class="text-primary">*</span></label>
                                                                                                        <select class="select2 form-control aiz-selectpicker" name="country_id"
                                                                                                            data-toggle="select2" data-placeholder="Choose ..."
                                                                                                            data-live-search="true" onchange="get_states(this.value);" required>
                                                                                                            <option selected value="{{ translate('Select Division') }}">
                                                                                                                {{ translate('Select Division') }}</option>
                                                                                                            @foreach (\App\Models\Country::where('status', 1)->get() as $country)
    <option value="{{ $country->id }}">
                                                                                                                    {{ $country->name }}
                                                                                                                </option>
    @endforeach
                                                                                                        </select>
                                                                                                    </div>


                                                                                                    <div class="form-group">
                                                                                                        <label>{{ translate('Upazila/Thana') }}<span
                                                                                                                class="text-primary">*</span></label>
                                                                                                        <select class="form-control mb-3 aiz-selectpicker"
                                                                                                            data-live-search="true" name="city_id" required
                                                                                                            onchange="get_branch(this.value);">
                                                                                                        </select>
                                                                                                    </div>
                                                                                                </div>


                                                                                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 mx-auto">
                                                                                                    <div class="form-group">
                                                                                                        <label for="country">{{ translate('Date Of Birth') }}</label>
                                                                                                        <input type="date" name="date0fbirth"
                                                                                                            class="form-control{{ $errors->has('date0fbirth') ? ' is-invalid' : '' }}"
                                                                                                            value="{{ old('date0fbirth') }}"
                                                                                                            placeholder="{{ translate('Date Of Barth') }}" name="date0fbirth">
                                                                                                        @if ($errors->has('date0fbirth'))
    <span class="invalid-feedback" role="alert">
                                                                                                                <strong>{{ $errors->first('date0fbirth') }}</strong>
                                                                                                            </span>
    @endif
                                                                                                    </div>

                                                                                                    <div class="form-group">
                                                                                                        <label for="country">{{ translate('District') }}<span
                                                                                                                class="text-primary">*</span></label>
                                                                                                        <select class="select2 form-control aiz-selectpicker" name="state_id"
                                                                                                            data-toggle="select2" data-placeholder="Choose ..."
                                                                                                            data-live-search="true" onchange="get_city(this.value);" required>
                                                                                                        </select>
                                                                                                    </div>


                                                                                                    <div class="form-group">
                                                                                                        <label>{{ translate('Branch Name') }} <span
                                                                                                                class="text-primary">*</span></label>
                                                                                                        <select class="form-control mb-3 aiz-selectpicker"
                                                                                                            data-live-search="true" name="branch_id" required>
                                                                                                        </select>
                                                                                                    </div>

                                                                                                </div>

                                                                                                <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 mx-auto">
                                                                                                    <div class="form-group">
                                                                                                        <label>{{ translate('Address') }} <span
                                                                                                                class="text-primary">*</span></label>
                                                                                                        <input type="text"
                                                                                                            class="form-control{{ $errors->has('address') ? ' is-invalid' : '' }}"
                                                                                                            value="{{ old('address') }}"
                                                                                                            placeholder="{{ translate('Full address') }}" name="address">
                                                                                                        @if ($errors->has('address'))
    <span class="invalid-feedback" role="alert">
                                                                                                                <strong>{{ $errors->first('address') }}</strong>
                                                                                                            </span>
    @endif
                                                                                                    </div>
                                                                                                </div>


                                                                                            </div>



                                                                                            <div class="row">
                                                                                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 mx-auto">
                                                                                                    <div class="form-group">
                                                                                                        <label>{{ translate('Phone') }} <span class="text-primary">*</span></label></label>
                                                                                                        <input type="text"
                                                                                                            class="form-control{{ $errors->has('phone') ? ' is-invalid' : '' }}"
                                                                                                            value="{{ old('phone') }}"
                                                                                                            placeholder="{{ translate('Phone') }}" name="phone">
                                                                                                        @if ($errors->has('phone'))
    <span class="invalid-feedback" role="alert">
                                                                                                                <strong>{{ $errors->first('phone') }}</strong>
                                                                                                            </span>
    @endif
                                                                                                    </div>

                                                                                                    <div class="form-group">
                                                                                                        <label>{{ translate('Password') }}<span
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
                                                                                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 mx-auto">

                                                                                                     <div class="form-group">
                                                                                                        <label>{{ translate('Email') }}</label>
                                                                                                        <input type="email"
                                                                                                            class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                                                                                            value="{{ old('email') }}"
                                                                                                            placeholder="{{ translate('Email') }}" name="email">
                                                                                                        @if ($errors->has('email'))
    <span class="invalid-feedback" role="alert">
                                                                                                                <strong>{{ $errors->first('email') }}</strong>
                                                                                                            </span>
    @endif
                                                                                                    </div>


                                                                                                    @if (addon_is_activated('otp_system'))
    {{-- <div class="form-group">
                                                        <label>{{ translate('Phone') }}<span
                                                            class="text-primary">*</span></label>
                                                        <input type="tel"
                                                            class="form-control{{ $errors->has('phone') ? ' is-invalid' : '' }}"
                                                            value="{{ old('phone') }}" placeholder="Phone" name="phone"
                                                            autocomplete="off">
                                                    </div> --}}

                                                                                                        {{-- <input type="hidden" name="country_code" value=""> --}}

                                                                                                        {{-- <div class="form-group">
                                                        <input type="email"
                                                            class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}"
                                                            value="{{ old('email') }}"
                                                            placeholder="{{ translate('Email') }}" name="email"
                                                            autocomplete="off">
                                                        @if ($errors->has('email'))
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $errors->first('email') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div> --}}

                                                                                                        {{-- <div class="form-group text-right">
                                                        <button class="btn btn-link p-0 opacity-50 text-reset"
                                                            type="button"
                                                            onclick="toggleEmailPhone(this)">{{ translate('Use Email Instead') }}</button>
                                                    </div>
                                                @else --}}
    @endif

                                                                                                    <div class="form-group">
                                                                                                        <label>{{ translate('Confirm Password') }} <span
                                                                                                            class="text-primary">*</span></label>
                                                                                                        <input type="password" class="form-control"
                                                                                                            placeholder="{{ translate('Confirm Password') }}"
                                                                                                            name="password_confirmation">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>






                                                                                            @if (get_setting('google_recaptcha') == 1)
    <div class="form-group">
                                                                                                    <div class="g-recaptcha" data-sitekey="{{ env('CAPTCHA_KEY') }}"></div>
                                                                                                </div>
    @endif

                                                                                            <div class="mb-3">
                                                                                                <label class="aiz-checkbox">
                                                                                                    <input type="checkbox" name="checkbox_example_1" required>
                                                                                                    <span
                                                                                                        class=opacity-60>{{ translate('By signing up you agree to our terms and conditions.') }}</span>
                                                                                                    <span class="aiz-square-check"></span>
                                                                                                </label>
                                                                                            </div>

                                                                                            <div class="mb-5">
                                                                                                <button type="submit"
                                                                                                    class="btn btn-primary btn-block fw-600">{{ translate('Create Account') }}</button>
                                                                                            </div>
                                                                                        </form>
                                                                                        @if (get_setting('google_login') == 1 ||
                                                                                                get_setting('facebook_login') == 1 ||
                                                                                                get_setting('twitter_login') == 1 ||
                                                                                                get_setting('apple_login') == 1)
    <div class="separator mb-3">
                                                                                                <span class="bg-white px-3 opacity-60">{{ translate('Or Join With') }}</span>
                                                                                            </div>
                                                                                            <ul class="list-inline social colored text-center mb-5">
                                                                                                @if (get_setting('facebook_login') == 1)
    <li class="list-inline-item">
                                                                                                        <a href="{{ route('social.login', ['provider' => 'facebook']) }}"
                                                                                                            class="facebook">
                                                                                                            <i class="lab la-facebook-f"></i>
                                                                                                        </a>
                                                                                                    </li>
    @endif
                                                                                                @if (get_setting('google_login') == 1)
    <li class="list-inline-item">
                                                                                                        <a href="{{ route('social.login', ['provider' => 'google']) }}"
                                                                                                            class="google">
                                                                                                            <i class="lab la-google"></i>
                                                                                                        </a>
                                                                                                    </li>
    @endif
                                                                                                @if (get_setting('twitter_login') == 1)
    <li class="list-inline-item">
                                                                                                        <a href="{{ route('social.login', ['provider' => 'twitter']) }}"
                                                                                                            class="twitter">
                                                                                                            <i class="lab la-twitter"></i>
                                                                                                        </a>
                                                                                                    </li>
    @endif
                                                                                                @if (get_setting('apple_login') == 1)
    <li class="list-inline-item">
                                                                                                        <a href="{{ route('social.login', ['provider' => 'apple']) }}"
                                                                                                            class="apple">
                                                                                                            <i class="lab la-apple"></i>
                                                                                                        </a>
                                                                                                    </li>
    @endif
                                                                                            </ul>
    @endif
                                                                                    </div>
                                                                                    <div class="text-center">
                                                                                        <p class="text-muted mb-0">{{ translate('Already have an account?') }}</p>
                                                                                        <a href="{{ route('user.login') }}">{{ translate('Log In') }}</a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </section> -->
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
        $(document).ready(function() {
            // Union    
            $('#upazila-select').on('change', function() {
                var selectedUpazila = $(this).val();

                $('#zone-select option').each(function() {
                    var cityId = $(this).data('city');

                    if (!cityId || cityId == selectedUpazila) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });

                $('#zone-select').val('');
            });

            // Trigger manually once on load
            $('#upazila-select').trigger('change');
        });
    </script>

    <script>
        // bazar
        $('#zone-select').on('change', function() {
            var selectedZone = $(this).val();


            $('#bazar-select option').each(function() {
                var zoneId = $(this).data('zone');
                console.log('Checking Bazar:', $(this).text(), 'Zone:', zoneId);

                if (!zoneId || zoneId == selectedZone) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });

            $('#bazar-select').val('');
        });
    </script>

   

@endsection
