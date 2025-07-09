<style>
    /* Button and fade-in animation settings */
    .btn-sm {
        padding: 0.416rem 1rem;
        font-size: 0.8125rem;
        width: 180px;
    }

    /* Hide dropdown initially */
    .dropdown-menu {
        display: none;
        opacity: 0;
    }

    /* Fade-in animation */
    .fade-in {
        animation: fadeIn 1s ease-in forwards;
    }

    /* Keyframes for fade-in effect */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @media (max-width:767px) {
        .phone1 {
            display: block !important;
        }
    }

    .phone1 {
        display: none;
    }
</style>


{{-- style on location --}}
<style>
    #locationSearchForm .form-select {
        border-radius: 0.375rem;
        transition: all 0.2s ease;
    }

    #locationSearchForm .form-select:not(:last-child) {
        border-right: 0;
    }

    #locationSearchForm .input-group {
        border-radius: 0.375rem;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    #locationSearchForm .btn-primary {
        border-radius: 0 0.375rem 0.375rem 0;
        padding: 0.5rem 1.5rem;
    }

    /* Mobile responsiveness */
    @media (max-width: 768px) {
        #locationSearchForm .form-select {
            margin-bottom: 0.75rem;
        }

        #locationSearchForm .btn-primary span {
            display: none;
        }
    }

    /* Loading state */
    .loading {
        position: relative;
    }

    .loading::after {
        content: "";
        position: absolute;
        top: 50%;
        right: 1rem;
        width: 20px;
        height: 20px;
        border: 3px solid #fff;
        border-radius: 50%;
        border-left-color: #007bff;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">



@if (get_setting('topbar_banner') != null)
    <div class="position-relative top-banner removable-session z-1035 d-none" data-key="top-banner" data-value="removed">
        <a href="{{ get_setting('topbar_banner_link') }}" class="d-block text-reset">
            <img src="{{ uploaded_asset(get_setting('topbar_banner')) }}" class="w-100 mw-100 h-50px h-lg-auto img-fit">
        </a>
        <button class="btn text-white absolute-top-right set-session s" data-key="top-banner" data-value="removed"
            data-toggle="remove-parent" data-parent=".top-banner">
            <i class="la la-close la-2x"></i>
        </button>
    </div>
@endif
<!-- Top Bar -->
<div class="top-navbar bg-white border-bottom border-secondary z-1035 h-35px h-sm-auto">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col">
                <ul class="list-inline d-flex justify-content-between justify-content-lg-start mb-0">
                    {{-- @if (get_setting('show_language_switcher') == 'on')
                    <li class="list-inline-item dropdown mr-3" id="lang-change">
                        @php
                            if(Session::has('locale')){
                                $locale = Session::get('locale', Config::get('app.locale'));
                            }
                            else{
                                $locale = 'en';
                            }
                        @endphp
                        <a href="javascript:void(0)" class="dropdown-toggle text-reset py-2" data-toggle="dropdown" data-display="static">
                            <img src="{{ static_asset('assets/img/placeholder.jpg') }}" data-src="{{ static_asset('assets/img/flags/'.$locale.'.png') }}" class="mr-2 lazyload" alt="{{ \App\Models\Language::where('code', $locale)->first()->name }}" height="11">
                            <span class="opacity-60">{{ \App\Models\Language::where('code', $locale)->first()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-left">
                            @foreach (\App\Models\Language::where('status', 1)->get() as $key => $language)
                                <li>
                                    <a href="javascript:void(0)" data-flag="{{ $language->code }}" class="dropdown-item @if ($locale == $language) active @endif">
                                        <img src="{{ static_asset('assets/img/placeholder.jpg') }}" data-src="{{ static_asset('assets/img/flags/'.$language->code.'.png') }}" class="mr-1 lazyload" alt="{{ $language->name }}" height="11">
                                        <span class="language">{{ $language->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    @endif --}}


                </ul>
            </div>

            <div class="col-8 text-right d-none d-lg-block p-2 " style="margin-left:290px">
                <div class="row align-items-center">
                    @if (get_setting('show_social_links'))
                        <div class="col-lg-4">
                            <ul class="list-inline my-3 my-md-0 social colored text-center">
                                @if (get_setting('facebook_link'))
                                    <li class="list-inline-item">
                                        <a href="{{ get_setting('facebook_link') }}" target="_blank" class="facebook">
                                            <i class="lab la-facebook-f"></i>
                                        </a>
                                    </li>
                                @endif
                                @if (get_setting('twitter_link'))
                                    <li class="list-inline-item">
                                        <a href="{{ get_setting('twitter_link') }}" target="_blank" class="twitter">
                                            <i class="lab la-twitter"></i>
                                        </a>
                                    </li>
                                @endif
                                @if (get_setting('instagram_link'))
                                    <li class="list-inline-item">
                                        <a href="{{ get_setting('instagram_link') }}" target="_blank" class="instagram">
                                            <i class="lab la-instagram"></i>
                                        </a>
                                    </li>
                                @endif
                                @if (get_setting('youtube_link'))
                                    <li class="list-inline-item">
                                        <a href="{{ get_setting('youtube_link') }}" target="_blank" class="youtube">
                                            <i class="lab la-youtube"></i>
                                        </a>
                                    </li>
                                @endif
                                @if (get_setting('linkedin_link'))
                                    <li class="list-inline-item">
                                        <a href="{{ get_setting('linkedin_link') }}" target="_blank" class="linkedin">
                                            <i class="lab la-linkedin-in"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @endif

                    <div class="col-lg-8 d-flex justify-content-end align-items-center">
                       <ul class="list-inline mb-0">

                        @auth
                            <li class="list-inline-item">
                                @if (Auth::user()->user_type == 'seller')
                                    <a href="{{ route('seller.dashboard') }}" class="btn btn-outline-primary btn-xs px-3 py-1 rounded-pill">
                                        {{ translate('My Panel') }}
                                    </a>
                                @else
                                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-xs px-3 py-1 rounded-pill">
                                        {{ translate('My Panel') }}
                                    </a>
                                @endif
                            </li>
                            <li class="list-inline-item">
                                <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-xs px-3 py-1 rounded-pill">
                                    {{ translate('Logout') }}
                                </a>
                            </li>
                        @else
                            <li class="list-inline-item">
                                <a href="{{ route('user.login') }}" class="btn btn-primary btn-xs px-3 py-1 rounded-pill">
                                    {{ translate('Seller Login') }}
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a href="{{ route('user.registration') }}" class="btn btn-success btn-xs px-3 py-1 rounded-pill">
                                    {{ translate('Seller Register') }}
                                </a>
                            </li>
                        @endauth

                        


                        



                    </ul>
                    
                            <!-- {{-- If customer is NOT logged in --}} -->
                            @if (!Auth::guard('customerlogin')->check())
                                <li class="list-inline-item">
                                    <a href="{{ route('customer.login.form') }}" class="btn btn-outline-primary btn-xs px-3 py-1 rounded-pill">
                                        {{ translate('Customer Login') }}
                                    </a>
                                </li>
                            @else

                            

                                <!-- {{-- If customer IS logged in, show dropdown --}} -->
                                <li class="list-inline-item dropdown">
                                <a href="#" class="dropdown-toggle d-flex align-items-center text-dark text-decoration-none px-3 py-2"
                                    id="customerDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                                    style="font-size: 1.1rem; font-weight: 600;">
                                        <i class="bi bi-person-circle" style="font-size: 2rem;"></i>&nbsp;&nbsp;
                                        {{ Auth::guard('customerlogin')->user()->name }}
                                </a>




                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="customerDropdown">
                                        <li><a class="dropdown-item" href="{{route('customer.dashboard')}}">Dashboard</a></li>
                                        <li>
                                            <form method="POST" action="{{ route('customer.logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item">Logout</button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                    </div>
                </div>
            </div>



        </div>
    </div>
</div>
<!-- END Top Bar -->
<style>
    ul.social.colored i {
        color: #fff;
        margin: 8px;
    }
</style>
<!-- END Top Bar -->

<header class="@if (get_setting('header_stikcy') == 'on') sticky-top @endif z-1020 bg-white border-bottom shadow-sm">
    <div class="position-relative logo-bar-area z-1">
        <div class="container">
            <div class="d-flex align-items-center">
                <div class="col-auto col-xl-3 pl-0 pr-3 d-flex align-items-center">
                    <a class="d-block py-20px mr-3 ml-0" href="{{ route('home') }}">
                        @php
                            $header_logo = get_setting('header_logo');
                        @endphp
                        @if ($header_logo != null)
                            <img src="{{ uploaded_asset($header_logo) }}" alt="{{ env('APP_NAME') }}"
                                class="mw-100 h-60px h-md-50px" height="50" width="70">
                        @else
                            <img src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}"
                                class="mw-100 h-60px h-md-50px" height="40">
                        @endif
                    </a>
                    @if (Route::currentRouteName() != 'home')
                        <div class="d-none d-lg-block align-self-stretch category-menu-icon-box ml-auto mr-0">
                            <div class="h-100 d-flex align-items-center" id="category-menu-icon">
                                <div
                                    class="dropdown-toggle navbar-light bg-light h-40px w-50px pl-2 rounded border c-pointer">
                                    <span class="navbar-toggler-icon"></span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="d-lg-block d-block" style="margin-left: 400px">
                    <ul class="d-flex align-items-center gap-5" style="margin-left:80px; padding: 0; list-style: none;">
                        <!-- Icons list -->
                        <ul class="d-flex align-items-center gap-5"
                            style="list-style: none; padding: 0; margin: 0; gap: 25px;">
                            <li>
                                <a class="phone1 d-flex align-items-center justify-content-center" href=""
                                    style="color: black;">
                                    <img src="{{ static_asset('telephone-call_3059561.png') }}" alt="Phone Call Icon"
                                        style="width: 30px; height: 30px;">
                                </a>
                            </li>

                            <li>
                                <a class="phone1 d-flex align-items-center justify-content-center" href=""
                                    style="color: black;">
                                    <img src="{{ static_asset('message_7699167.png') }}" alt="Phone Call Icon"
                                        style="width: 30px; height: 30px;">
                                </a>
                            </li>
                            <li>
                                <a class="phone1 d-flex align-items-center justify-content-center" href=""
                                    style="color: black;">
                                    <img src="{{ static_asset('image.png') }}" alt="Phone Call Icon"
                                        style="width: 30px; height: 30px;">
                                </a>
                            </li>
                        </ul>

                        <!-- Language switcher -->
                        @if (get_setting('show_language_switcher') == 'on')
                        <li class="dropdown" id="lang-change" style="margin-left: 30px;">
                            @php
                                $locale = Session::has('locale') ? Session::get('locale') : 'en';
                            @endphp
                            <a href="javascript:void(0)" class="dropdown-toggle text-reset py-2 d-flex align-items-center" data-toggle="dropdown">
                                <i class="las la-globe" style="font-size: 1.5rem; margin-right: 5px;"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-left">
                                @foreach (\App\Models\Language::where('status', 1)->get() as $language)
                                    <li>
                                        <a href="javascript:void(0)" data-flag="{{ $language->code }}" 
                                            class="dropdown-item @if ($locale == $language->code) active @endif">
                                            <img src="{{ static_asset('assets/img/placeholder.jpg') }}" 
                                                data-src="{{ static_asset('assets/img/flags/' . $language->code . '.png') }}" 
                                                class="mr-1 lazyload" 
                                                alt="{{ $language->name }}" 
                                                height="15">
                                            <span class="language text-dark">{{ $language->name }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

                    <!-- Currency Switcher with Icon -->
                    @if (get_setting('show_currency_switcher') == 'on')
                    <li class="dropdown ml-4" id="currency-change">
                        @php
                            $currency_code = Session::has('currency_code') 
                                ? Session::get('currency_code') 
                                : \App\Models\Currency::findOrFail(get_setting('system_default_currency'))->code;
                        @endphp
                        <a href="javascript:void(0)" class="dropdown-toggle text-reset py-2 d-flex align-items-center" data-toggle="dropdown">
                            <span class="currency-icon">
                                <i class="fa-solid fa-coins"></i>
                                <i class="fa-solid fa-dollar-sign currency-symbol"></i> 
                            </span> {{-- Stylish Currency Icon --}}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right">
                            @foreach (\App\Models\Currency::where('status', 1)->get() as $currency)
                                <li>
                                    <a class="dropdown-item @if ($currency_code == $currency->code) active @endif" 
                                        href="javascript:void(0)" 
                                        data-currency="{{ $currency->code }}">
                                        <span class="currency-icon">
                                            <i class="fa-solid fa-money-bill-wave"></i>
                                            <i class="fa-solid fa-dollar-sign currency-symbol"></i>
                                        </span>
                                        <strong>{{ $currency->name }}</strong> <span class="text-muted">({{ $currency->symbol }})</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endif
                
                    

                    </ul>
                </div>

                {{-- <div class="d-lg-none  mr-0">
                    <a class="p-2 d-block text-reset" href="javascript:void(0);" data-toggle="class-toggle" data-target=".front-header-search">
                        <i class="las la-search la-flip-horizontal la-2x"></i>
                    </a>
                </div> --}}
                {{--  --}}





                {{-- <div class="d-none d-lg-none ml-3 mr-0">
                    <div class="nav-search-box">
                        <a href="#" class="nav-box-link">
                            <i class="la la-search la-flip-horizontal d-inline-block nav-box-icon"></i>
                        </a>
                    </div>
                </div> --}}

                {{-- <div class="d-none d-lg-block ml-3 mr-0">
                    <div class="" id="compare">
                        @include('frontend.partials.compare')
                    </div>
                </div> --}}

                {{-- <div class="d-none d-lg-block ml-3 mr-0">
                    <div class="" id="wishlist">
                        @include('frontend.partials.wishlist')
                    </div>
                </div> --}}


                <li class="d-lg-block" style="list-style: none;margin-left:15px">
                    <a style="color: black;margin-top:20px;" class="phone1" href=""><i
                            style="font-size: 2em;" class="las la-phone-volume"></i></a>
                </li>
                <li style="list-style: none;margin-left:15px">
                    <a style="color: black;margin-top:20px;" class="phone1" href=""><i
                            style="font-size: 2rem;" class="lab la-rocketchat"></i></a>
                </li>
                <li style="list-style: none;margin-left:15px">
                    <a style="color: black;margin-top:20px;" class="phone1" href=""><i
                            style="font-size: 2rem;" class="las la-eye-dropper"></i></a>
                </li>

                <div class="d-none   align-self-stretch ml-3 mr-0" data-hover="dropdown">
                    <div class="nav-cart-box dropdown h-100" id="cart_items">
                        @include('frontend.partials.cart')
                    </div>
                </div>

            </div>
        </div>


        {{-- <div class="flex-grow-1 col-md-10 front-header-search d-flex align-items-center bg-white" >
            <div class="position-relative flex-grow-1">
                <form action="{{ route('search') }}" method="GET" class="stop-propagation">
                    <div class="d-flex position-relative align-items-center">
                        <div class="d-lg-none" data-toggle="class-toggle" data-target=".front-header-search">
                            <button class="btn px-2" type="button"><i class="la la-2x la-long-arrow-left"></i></button>
                        </div>
                        <div class="input-group">
                            <input type="text" class="border-0 border-lg form-control" id="search" name="keyword" @isset($query)
                                value="{{ $query }}"
                            @endisset placeholder="{{translate('I am shopping for...')}}" autocomplete="off">
                            <div class="input-group-append d-none d-lg-block">
                                <button class="btn btn-primary" type="submit">
                                    <i class="la la-search la-flip-horizontal fs-18"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="typed-search-box stop-propagation document-click-d-none d-none  bg-white rounded shadow-lg position-absolute left-0 top-100 w-100" style="min-height: 200px">
                    <div class="search-preloader absolute-top-center">
                        <div class="dot-loader"><div></div><div></div><div></div></div>
                    </div>
                    <div class="search-nothing d-none p-3 text-center fs-16">

                    </div>
                    <div id="search-content" class="text-left">
                    </div>
                </div>
            </div>
        </div> --}}

        @if (Route::currentRouteName() != 'home')
            <div class="hover-category-menu position-absolute w-100 top-100 left-0 right-0 d-none z-3"
                id="hover-category-menu">
                <div class="container">
                    <div class="row gutters-10 position-relative">
                        <div class="col-lg-3 position-static">
                            @include('frontend.partials.category_menu')
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>


    {{-- @if (get_setting('header_menu_labels') != null)
        <div class="bg-white border-top border-gray-200 py-1 d-none d-lg-block">
            <div class="container">
                <ul class="list-inline mb-0 pl-0 mobile-hor-swipe text-center">
                    @foreach (json_decode(get_setting('header_menu_labels'), true) as $key => $value)
                    <li class="list-inline-item mr-0">
                        <a href="{{ json_decode( get_setting('header_menu_links'), true)[$key] }}" class="opacity-60 fs-14 px-3 py-2 d-inline-block fw-600 hov-opacity-100 text-reset">
                            {{ translate($value) }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif --}}

</header>


<!-- Location Search Container -->
<div class="  col-lg-12 ">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm">
                <div class="card-body" style="margin-left: 100px">
                    <form id="locationSearchForm">
                        <!-- Location Filters -->
                        <div class="row g-2 mb-5">
                            <!-- District -->
                            <div class="col-6 col-md-2">
                                <select class="form-select form-control" id="division" required>
                                    <option value="">Select Division</option>
                                    <option value="">Rajshahi</option>
                                    <!-- Options populated dynamically -->
                                </select>
                            </div>

                            <!-- Zila -->
                            <div class="col-6 col-md-2">
                                <select class="form-select form-control" id="zila">
                                    <option value="">Select Zilla</option>
                                    <option value="">Pabna</option>
                                </select>
                            </div>

                            <!-- Upozilla -->
                            <div class="col-6 col-md-2">
                                <select class="form-select form-control" id="upozilla">
                                    <option value="">Select Upozilla</option>
                                    <option value="">Bera</option>
                                </select>
                            </div>

                            <!-- Union -->
                            <div class="col-6 col-md-2">
                                <select class="form-select form-control" id="union">
                                    <option value="">Select Union</option>
                                    <option value="">9</option>
                                </select>
                            </div>

                            <!-- Bazar -->
                            <div class="col-6 col-md-2">
                                <select class="form-select form-control" id="bazar">
                                    <option value="">Select Bazar</option>
                                    <option value="">Bera Bazar</option>
                                </select>
                            </div>

                            <!-- Search Input -->
                            <div class="col-12 col-md-8 col-lg-10 my-3">
                                <form action="{{ route('search') }}" method="GET" class="stop-propagation">
                                    <div class="d-flex position-relative align-items-center">
                                        <div class="input-group">
                                            <input type="text" class="border-1 border-lg form-control"
                                                id="search" name="keyword"
                                                @isset($query)
                                                        value="{{ $query }}"
                                                    @endisset
                                                placeholder="{{ translate('I am shopping for...') }}"
                                                autocomplete="off">
                                            <div class="input-group-append d-block d-lg-block">
                                                <button class="btn btn-primary" type="submit">
                                                    <i class="la la-search la-flip-horizontal fs-18"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Advanced Options -->
                        {{-- <div class="advanced-options collapse" id="advancedOptions">
                                    <div class="row g-3">
                                        <div class="col-12 col-md-4">
                                            <select class="form-select" id="category">
                                                <option value="">All Categories</option>
                                                <!-- Category options -->
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <input type="number"
                                                   class="form-control"
                                                   placeholder="Price range (min)"
                                                   id="priceMin">
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <input type="number"
                                                   class="form-control"
                                                   placeholder="Price range (max)"
                                                   id="priceMax">
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end mt-3">
                                    <a href="#advancedOptions"
                                       class="text-decoration-none"
                                       data-bs-toggle="collapse"
                                       role="button">
                                        <i class="fas fa-sliders-h me-2"></i>
                                        Advanced Options
                                    </a>
                                </div> --}}
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>




<div class="modal fade" id="order_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div id="order-details-modal-body">

            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('signup-signin-btn').addEventListener('click', function() {
        var dropdown = document.getElementById('dropdown-menu');

        // Toggle display and add/remove fade-in effect
        if (dropdown.style.display === 'none' || dropdown.style.display === '') {
            dropdown.style.display = 'block';
            dropdown.classList.add('fade-in');
        } else {
            dropdown.style.display = 'none';
            dropdown.classList.remove('fade-in');
        }
    });
</script>
@section('script')
    <script type="text/javascript">
        function show_order_details(order_id) {
            $('#order-details-modal-body').html(null);

            if (!$('#modal-size').hasClass('modal-lg')) {
                $('#modal-size').addClass('modal-lg');
            }

            $.post('{{ route('orders.details') }}', {
                _token: AIZ.data.csrf,
                order_id: order_id
            }, function(data) {
                $('#order-details-modal-body').html(data);
                $('#order_details').modal();
                $('.c-preloader').hide();
                AIZ.plugins.bootstrapSelect('refresh');
            });
        }
    </script>
@endsection

{{-- location --}}
<script>
    $(document).ready(function() {
        // Location hierarchy data (replace with actual API calls)
        const locationData = {
            divisions: ["Dhaka", "Chittagong", "Khulna"],
            zilas: {
                Dhaka: ["Dhaka", "Faridpur", "Gazipur"],
                Chittagong: ["Chittagong", "Cox's Bazar", "Rangamati"],
                Khulna: ["Khulna", "Jessore", "Satkhira"]
            },
            upozilas: {
                Dhaka: ["Dhanmondi", "Gulshan", "Mohammadpur"],
                "Cox's Bazar": ["Cox's Bazar Sadar", "Ramu", "Ukhiya"]
            },
            // Add more levels as needed
        };

        // District change handler
        $('#division').on('change', function() {
            const division = $(this).val();
            const $zila = $('#zila');

            // Enable and populate next level
            if (division) {
                $zila.prop('disabled', false)
                    .html(`<option value="">Select Zila</option>`)
                    .append(locationData.zilas[division].map(z =>
                        `<option value="${z}">${z}</option>`))
                    .trigger('change');
            } else {
                $zila.prop('disabled', true).html('<option value="">Select Zila</option>');
            }

            // Reset subsequent fields
            $('#upozilla, #union, #bazar').prop('disabled', true)
                .html('<option value="">Select</option>');
        });

        // Zila change handler (similar pattern for other levels)
        $('#zila').on('change', function() {
            // Implement similar logic for Upozilla
            // Add loading state if using API
        });

        // Form submission
        $('#locationSearchForm').on('submit', function(e) {
            e.preventDefault();

            // Add loading state
            $(this).addClass('loading');

            // Simulate API call
            setTimeout(() => {
                $(this).removeClass('loading');
                // Process search results
                console.log('Searching for:', {
                    district: $('#district').val(),
                    zila: $('#zila').val(),
                    query: $('#searchQuery').val()
                });
            }, 1500);
        });
    });
</script>
