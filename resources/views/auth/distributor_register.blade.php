@extends('frontend.layouts.app')

@section('content')
    <div class="aiz-main-wrapper d-flex flex-column justify-content-md-center bg-white">
        <section class="bg-white overflow-hidden">
            <div class="row">
                <div class="col-xxl-6 col-xl-9 col-lg-10 col-md-7 mx-auto py-lg-4">
                    <div class="card shadow-none rounded-0 border-0">
                        <div class="row no-gutters">
                            <!-- Left Side Image-->


                            <!-- Right Side -->
                            <div class="col-lg-12 p-4 p-lg-5 d-flex flex-column justify-content-center border right-content"
                                style="height: auto;">
                                <!-- Site Icon -->

                                <!-- Titles -->
                                <div class="text-center text-lg-left">
                                    <h1 class="fs-20 fs-md-24 fw-700 text-primary" style="text-transform: uppercase;">
                                        {{ translate('Create an Distributor account') }}
                                    </h1>
                                </div>

                                <!-- Register form -->
                                <div class="pt-3">
                                    <div class="">
                                        <form id="reg-form" class="form-default" role="form"
                                            action="{{ route('distributor-register') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <!-- Wonner image -->
                                            <div class="form-group">
                                                <label for="owner_image"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Compnay Owner Pic') }}</label>
                                                <input type="file"
                                                    class="form-control rounded-0{{ $errors->has('owner_image') ? ' is-invalid' : '' }}"
                                                    value="{{ old('owner_image') }}" placeholder="{{ translate('') }}"
                                                    name="owner_image" >
                                                @if ($errors->has('owner_image'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('owner_image') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <label for="name"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Owner Name') }}</label>
                                                <input type="text"
                                                    class="form-control rounded-0{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                                    value="{{ old('name') }}" placeholder="{{ translate('Full Name') }}"
                                                    name="name" >
                                                @if ($errors->has('name'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('name') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <label for="name"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Email') }}</label>
                                                <input type="text"
                                                    class="form-control rounded-0{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                                    value="{{ old('email') }}" placeholder="{{ translate('Enter your  email') }}"
                                                    name="email" >
                                                @if ($errors->has('email'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('email') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <!-- Date of Birth -->
                                            <div class="form-group">
                                                <label for="Date_of_birth"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Date of Birth') }}</label>
                                                <input type="date"
                                                    class="form-control rounded-0{{ $errors->has('Date_of_birth') ? ' is-invalid' : '' }}"
                                                    value="{{ old('Date_of_birth') }}"
                                                    placeholder="{{ translate('Date of Birth') }}" name="Date_of_birth"
                                                    >
                                                @if ($errors->has('Date_of_birth'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('Date_of_birth') }}</strong>
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="form-group">
                                                <label for="company_name"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Company Name') }}</label>
                                                <input type="text"
                                                    class="form-control rounded-0{{ $errors->has('company_name') ? ' is-invalid' : '' }}"
                                                    value="{{ old('company_name') }}"
                                                    placeholder="{{ translate('Company Name') }}" name="company_name"
                                                    >
                                                @if ($errors->has('company_name'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('company_name') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <!-- Name -->


                                            <!-- company address -->
                                            <div class="form-group">
                                                <label for="Mother_name"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Company Address') }}</label>
                                                <input type="text"
                                                    class="form-control rounded-0{{ $errors->has('company_address') ? ' is-invalid' : '' }}"
                                                    value="{{ old('company_address') }}"
                                                    placeholder="{{ translate('Company Address') }}" name="company_address"
                                                    >
                                                @if ($errors->has('company_address'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('company_address') }}</strong>
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- compnay phone -->
                                            {{-- <div class="form-group">
                                                <label for="compnay_phone"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Company Phone Number') }}</label>
                                                <input type="number"
                                                    class="form-control rounded-0{{ $errors->has('compnay_phone') ? ' is-invalid' : '' }}"
                                                    value="{{ old('compnay_phone') }}"
                                                    placeholder="{{ translate('Phone') }}" name="compnay_phone" >
                                                @if ($errors->has('compnay_phone'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('compnay_phone') }}</strong>
                                                    </span>
                                                @endif
                                            </div> --}}
                                            <!-- Phone -->
                                            <div class="form-group phone-form-group mb-1">
                                                <label for="phone"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Owner Phone') }}</label>
                                                <input type="tel" id="phone-code"
                                                    class="form-control rounded-0{{ $errors->has('phone') ? ' is-invalid' : '' }}"
                                                    value="{{ old('phone') }}" placeholder="Owner Presonal Phone"
                                                    name="phone" autocomplete="off" >
                                                @error('phone')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <!-- Email or Phone -->
                                            @if (addon_is_activated('otp_system'))
                                                <div class="form-group phone-form-group mb-1">
                                                    <label for="phone"
                                                        class="fs-12 fw-700 text-dark">{{ translate('Phone') }}</label>
                                                    <input type="tel" id="phone-code"
                                                        class="form-control rounded-0{{ $errors->has('phone') ? ' is-invalid' : '' }}"
                                                        value="{{ old('phone') }}" placeholder="" name="phone"
                                                        autocomplete="off">
                                                </div>
                                                <input type="hidden" name="country_code" value="">

                                                {{-- <div class="form-group email-form-group mb-1 d-none">
                                                    <label for="email"
                                                        class="fs-12 fw-700 text-dark">{{ translate('Email') }}</label>
                                                    <input type="email"
                                                        class="form-control rounded-0 {{ $errors->has('email') ? ' is-invalid' : '' }}"
                                                        value="{{ old('email') }}"
                                                        placeholder="{{ translate('Email') }}" name="email"
                                                        autocomplete="off" >
                                                    @if ($errors->has('email'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('email') }}</strong>
                                                        </span>
                                                    @endif
                                                </div> --}}

                                                <div class="form-group text-right">
                                                    <button class="btn btn-link p-0 text-primary" type="button"
                                                        onclick="toggleEmailPhone(this)"><i>*{{ translate('Use Email Instead') }}</i></button>
                                                </div>
                                            @else
                                                <div class="form-group">
                                                    <label for="email"
                                                        class="fs-12 fw-700 text-dark">{{ translate('Email') }}</label>
                                                    <input type="email"
                                                        class="form-control rounded-0{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                                        value="{{ old('email') }}"
                                                        placeholder="{{ translate('Email') }}" name="email">
                                                    @if ($errors->has('email'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('email') }}</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif






                                            <!--Bussiness type -->
                                            <div class="form-group">
                                                <label for="business_type"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Business Type') }}</label>
                                                <input type="text"
                                                    class="form-control rounded-0{{ $errors->has('business_type') ? ' is-invalid' : '' }}"
                                                    value="{{ old('business_type') }}"
                                                    placeholder="{{ translate('Business Type') }}" name="business_type"
                                                    >
                                                @if ($errors->has('business_type'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('business_type') }}</strong>
                                                    </span>
                                                @endif
                                            </div>


                                            <!-- compnay banner image -->
                                            <div class="form-group">
                                                <label for="company_banner"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Company Banner') }}</label>
                                                <input type="file"
                                                    class="form-control rounded-0{{ $errors->has('company_banner') ? ' is-invalid' : '' }}"
                                                    value="{{ old('company_banner') }}" name="company_banner" >
                                                @if ($errors->has('company_banner'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('company_banner') }}</strong>
                                                    </span>
                                                @endif
                                            </div>



                                            <!--Nid -->
                                            <div class="form-group">
                                                <label for="nid"
                                                    class="fs-12 fw-700 text-dark">{{ translate('NID(front and back)') }}</label>
                                                <input type="file"
                                                    class="form-control rounded-0{{ $errors->has('nid') ? ' is-invalid' : '' }}"
                                                    value="{{ old('nid') }}" placeholder="{{ translate('Phone') }}"
                                                    name="nid" >
                                                @if ($errors->has('nid'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('nid') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <!-- Trade License -->
                                            <div class="form-group">
                                                <label for="Trade_license"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Trade License') }}</label>
                                                <input type="file"
                                                    class="form-control rounded-0{{ $errors->has('Trade_license') ? ' is-invalid' : '' }}"
                                                    name="Trade_license">
                                                @if ($errors->has('Trade_license'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('Trade_license') }}</strong>
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Tin Certificate -->
                                            <div class="form-group">
                                                <label for="Tin_certificate"
                                                    class="fs-12 fw-700 text-dark">{{ translate('TIN Certificate') }}</label>
                                                <input type="file"
                                                    class="form-control rounded-0{{ $errors->has('Tin_certificate') ? ' is-invalid' : '' }}"
                                                    name="Tin_certificate">
                                                @if ($errors->has('Tin_certificate'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('Tin_certificate') }}</strong>
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Password -->
                                            <div class="form-group mb-0">
                                                <label for="password"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Password') }}</label>
                                                <div class="position-relative">
                                                    <input type="password"
                                                        class="form-control rounded-0{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                                        placeholder="{{ translate('Password') }}" name="password">
                                                    <i class="password-toggle las la-2x la-eye"></i>
                                                </div>
                                                <div class="text-right mt-1">
                                                    <span
                                                        class="fs-12 fw-400 text-gray-dark">{{ translate('Password must contain at least 6 digits') }}</span>
                                                </div>
                                                @if ($errors->has('password'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('password') }}</strong>
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Password Confirm -->
                                            <div class="form-group">
                                                <label for="password_confirmation"
                                                    class="fs-12 fw-700 text-dark">{{ translate('Confirm Password') }}</label>
                                                <div class="position-relative">
                                                    <input type="password" class="form-control rounded-0"
                                                        placeholder="{{ translate('Confirm Password') }}"
                                                        name="password_confirmation">
                                                    <i class="password-toggle las la-2x la-eye"></i>
                                                </div>
                                            </div>
                                            <!-- Recaptcha -->
                                            @if (get_setting('google_recaptcha') == 1)
                                                <div class="form-group">
                                                    <div class="g-recaptcha" data-sitekey="{{ env('CAPTCHA_KEY') }}">
                                                    </div>
                                                </div>
                                                @if ($errors->has('g-recaptcha-response'))
                                                    <span class="invalid-feedback" role="alert"
                                                        style="display: block;">
                                                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                                    </span>
                                                @endif
                                            @endif

                                            <!-- Terms and Conditions -->
                                            <div class="mb-3">
                                                <label class="aiz-checkbox">
                                                    <input type="checkbox" name="checkbox_example_1"  required>
                                                    <span>{{ translate('By signing up you agree to our ') }}<a
                                                            href="{{ route('terms') }}"
                                                            class="fw-500">{{ translate('terms and conditions.') }}</a></span>
                                                    <span class="aiz-square-check"></span>
                                                </label>
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="mb-4 mt-4">
                                                <button type="submit"
                                                    class="btn btn-primary btn-block fw-600 rounded-0">{{ translate('Create Account') }}</button>
                                            </div>
                                        </form>

                                        <!-- Social Login -->
                                        @if (get_setting('google_login') == 1 ||
                                                get_setting('facebook_login') == 1 ||
                                                get_setting('twitter_login') == 1 ||
                                                get_setting('apple_login') == 1)
                                            <div class="text-center mb-3">
                                                <span
                                                    class="bg-white fs-12 text-gray">{{ translate('Or Join With') }}</span>
                                            </div>
                                            <ul class="list-inline social colored text-center mb-4">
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

                                    <!-- Log In -->
                                    <p class="fs-12 text-gray mb-0 mt-4">
                                        {{ translate('Already have an account?') }}
                                        <a href=""
                                            class="ml-2 fs-14 fw-700 animate-underline-primary">{{ translate('Log In') }}</a>
                                    </p>
                                </div>

                            </div>
                        </div>
                        <!-- Go Back -->
                        <div class="mt-3 mr-4 mr-md-0">
                            <a href="{{ url()->previous() }}"
                                class="ml-auto fs-14 fw-700 d-flex align-items-center text-primary"
                                style="max-width: fit-content;">
                                <i class="las la-arrow-left fs-20 mr-1"></i>
                                {{ translate('Back to Previous Page') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

{{-- @section('script')
    @if (get_setting('google_recaptcha') == 1)
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif

    <script type="text/javascript">
        @if (get_setting('google_recaptcha') == 1)
            // making the CAPTCHA a  field for form submission
            $(document).ready(function() {
                $("#reg-form").on("submit", function(evt) {
                    var response = grecaptcha.getResponse();
                    if (response.length == 0) {
                        // reCaptcha not verified
                        alert("please verify you are human!");
                        evt.preventDefault();
                        return false;
                    }
                    // captcha verified
                    // do the rest of your validations here
                    $("#reg-form").submit();
                });
            });
        @endif
    </script>
    <script>
        $(document).ready(function() {
            // When district is selected, load zila
            $('#district-select').on('change', function() {

                var selectedValue = $('input[name="distributor_type"]:checked')
                    .val(); // Get the selected value

                // You can now use the selected value
                if (selectedValue == 'Distributor') {
                    // Action if Distributor is selected
                } else if (selectedValue == 'Super_Distributor') {
                    return false; // Corrected return statement
                }

                var districtId = $(this).val();
                if (districtId) {
                    $.ajax({
                        url: '{{ route('get-zilas') }}',
                        type: 'GET',
                        data: {
                            district_id: districtId
                        },
                        success: function(response) {
                            if (response.zilas.length > 0) {
                                $('#zila-select').empty().append(
                                    '<option value="">{{ translate('Select Zila') }}</option>'
                                );
                                $.each(response.zilas, function(index, zila) {
                                    $('#zila-select').append('<option value="' + zila
                                        .id + '">' + zila.name + '</option>');
                                });
                                $('#zila-container').show();
                                $('#thana-container')
                                    .hide(); // Hide thana container until zila is selected
                            } else {
                                $('#zila-container').hide();
                            }
                        }
                    });
                } else {
                    $('#zila-container').hide();
                    $('#thana-container').hide();
                }
            });

            // When zila is selected, load thana
            $('#zila-select').on('change', function() {
                var zilaId = $(this).val();
                if (zilaId) {
                    $.ajax({
                        url: '{{ route('get-thanas') }}',
                        type: 'GET',
                        data: {
                            zila_id: zilaId
                        },
                        success: function(response) {
                            if (response.thanas.length > 0) {
                                $('#thana-select').empty().append(
                                    '<option value="">{{ translate('Select Thana') }}</option>'
                                );
                                $.each(response.thanas, function(index, thana) {
                                    $('#thana-select').append('<option value="' + thana
                                        .id + '">' + thana.name + '</option>');
                                });
                                $('#thana-container').show();
                            } else {
                                $('#thana-container').hide();
                            }
                        }
                    });
                } else {
                    $('#thana-container').hide();
                }
            });
        });
    </script>
@endsection --}}
