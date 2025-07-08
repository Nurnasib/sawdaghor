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
                                        <a href="{{ route('seller.dashboard') }}"
                                            class="btn btn-outline-primary btn-xs px-3 py-1 rounded-pill">
                                            {{ translate('My Panel') }}
                                        </a>
                                    @else
                                        <a href="{{ route('dashboard') }}"
                                            class="btn btn-outline-primary btn-xs px-3 py-1 rounded-pill">
                                            {{ translate('My Panel') }}
                                        </a>
                                    @endif
                                </li>
                                <li class="list-inline-item">
                                    <a href="{{ route('logout') }}"
                                        class="btn btn-outline-danger btn-xs px-3 py-1 rounded-pill">
                                        {{ translate('Logout') }}
                                    </a>
                                </li>
                            @else
                                <li class="list-inline-item">
                                    <a href="{{ route('user.login') }}"
                                        class="btn btn-primary btn-xs px-3 py-1 rounded-pill">
                                        {{ translate('Seller Login') }}
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="{{ route('user.registration') }}"
                                        class="btn btn-success btn-xs px-3 py-1 rounded-pill">
                                        {{ translate('Seller Register') }}
                                    </a>
                                </li>
                            @endauth








                        </ul>

                        <!-- {{-- If customer is NOT logged in --}} -->
                        @if (!Auth::guard('customerlogin')->check())
                            <li class="list-inline-item pl-1">
                                <a href="{{ route('customer.login.form') }}"
                                    class="btn btn-outline-primary btn-xs px-3 py-1 rounded-pill">
                                    {{ translate('Customer Login') }}
                                </a>
                            </li>
                        @else
                            <!-- {{-- If customer IS logged in, show dropdown --}} -->
                            <li class="list-inline-item dropdown">
                                <a href="#"
                                    class="dropdown-toggle d-flex align-items-center text-dark text-decoration-none px-3 py-2"
                                    id="customerDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                                    style="font-size: 1.1rem; font-weight: 600;">
                                    <i class="bi bi-person-circle" style="font-size: 2rem;"></i>&nbsp;&nbsp;
                                    {{ Auth::guard('customerlogin')->user()->name }}
                                </a>




                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="customerDropdown">
                                    <li><a class="dropdown-item" href="{{ route('customer.dashboard') }}">Dashboard</a>
                                    </li>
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
        color: #ffffff;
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
                    <ul class="d-flex align-items-center gap-5"
                        style="margin-left:80px; padding: 0; list-style: none;">
                        <!-- Icons list -->
                        <ul class="d-flex align-items-center gap-5"
                            style="list-style: none; padding: 0; margin: 0; gap: 25px;">
                            <li>
                                <a class="phone1 d-flex align-items-center justify-content-center" href=""
                                    style="color: rgb(0, 0, 0);">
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
                                <a href="javascript:void(0)"
                                    class="dropdown-toggle text-reset py-2 d-flex align-items-center"
                                    data-toggle="dropdown">
                                    <i class="las la-globe" style="font-size: 1.5rem; margin-right: 5px;"></i>
                                </a>


                                <ul class="dropdown-menu dropdown-menu-left">
                                    @foreach (\App\Models\Language::where('status', 1)->get() as $language)
                                        <li>
                                            <a href="javascript:void(0)" data-flag="{{ $language->code }}"
                                                class="dropdown-item @if ($locale == $language->code) active @endif">
                                                <img src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                    data-src="{{ static_asset('assets/img/flags/' . $language->code . '.png') }}"
                                                    class="mr-1 lazyload" alt="{{ $language->name }}"
                                                    height="15">
                                                <span class="language text-dark">{{ $language->name }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @endif
                        <link rel="stylesheet"
                            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

                        <!-- Currency Switcher with Icon -->
                        @if (get_setting('show_currency_switcher') == 'on')
                            <li class="dropdown ml-4" id="currency-change">
                                @php
                                    $currency_code = Session::has('currency_code')
                                        ? Session::get('currency_code')
                                        : \App\Models\Currency::findOrFail(get_setting('system_default_currency'))
                                            ->code;
                                @endphp
                                <a href="javascript:void(0)"
                                    class="dropdown-toggle text-reset py-2 d-flex align-items-center"
                                    data-toggle="dropdown">
                                    <span class="currency-icon">
                                        <i class="fa-solid fa-coins"></i>
                                        <i class="fa-solid fa-dollar-sign currency-symbol"></i>
                                    </span> {{-- Stylish Currency Icon --}}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    @foreach (\App\Models\Currency::where('status', 1)->get() as $currency)
                                        <li>
                                            <a class="dropdown-item @if ($currency_code == $currency->code) active @endif"
                                                href="javascript:void(0)" data-currency="{{ $currency->code }}">
                                                <span class="currency-icon">
                                                    <i class="fa-solid fa-money-bill-wave"></i>
                                                    <i class="fa-solid fa-dollar-sign currency-symbol"></i>
                                                </span>
                                                <strong>{{ $currency->name }}</strong> <span
                                                    class="text-muted">({{ $currency->symbol }})</span>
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
<section class="location-search-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card search-card animate-fade-in">
                    <!-- Card Header -->
                    <div class="card-header">
                        <h3 class="search-title">
                            <i class="fas fa-map-marker-alt"></i>
                            Find Products Near You
                        </h3>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <form id="locationSearchForm">
                            <!-- Location Filters -->
                            <div class="location-filters">
                                <h5 class="filter-title">
                                    <i class="fas fa-filter"></i>
                                    Select Your Location
                                </h5>

                                <div class="row g-4">
                                    <!-- Division -->
                                    <div class="col-6 col-md-2">
                                        <label class="form-label">Division</label>
                                        <select class="form-select" id="division" required>
                                            <option value="">Select Division</option>
                                            <option value="rajshahi">Rajshahi</option>
                                            <option value="dhaka">Dhaka</option>
                                            <option value="chittagong">Chittagong</option>
                                            <option value="khulna">Khulna</option>
                                            <option value="sylhet">Sylhet</option>
                                            <option value="barisal">Barisal</option>
                                            <option value="rangpur">Rangpur</option>
                                            <option value="mymensingh">Mymensingh</option>
                                        </select>
                                    </div>

                                    <!-- Zilla -->
                                    <div class="col-6 col-md-2">
                                        <label class="form-label">Zilla</label>
                                        <select class="form-select" id="zilla">
                                            <option value="">Select Zilla</option>
                                            <option value="pabna">Pabna</option>
                                            <option value="natore">Natore</option>
                                            <option value="sirajganj">Sirajganj</option>
                                            <option value="bogura">Bogura</option>
                                        </select>
                                    </div>

                                    <!-- Upozilla -->
                                    <div class="col-6 col-md-2">
                                        <label class="form-label">Upozilla</label>
                                        <select class="form-select" id="upozilla">
                                            <option value="">Select Upozilla</option>
                                            <option value="bera">Bera</option>
                                            <option value="santhia">Santhia</option>
                                            <option value="faridpur">Faridpur</option>
                                            <option value="ishwardi">Ishwardi</option>
                                        </select>
                                    </div>

                                    <!-- Union -->
                                    <div class="col-6 col-md-2">
                                        <label class="form-label">Union</label>
                                        <select class="form-select" id="union">
                                            <option value="">Select Union</option>
                                            <option value="union1">Union 1</option>
                                            <option value="union2">Union 2</option>
                                            <option value="union3">Union 3</option>
                                            <option value="union4">Union 4</option>
                                            <option value="union5">Union 5</option>
                                        </select>
                                    </div>

                                    <!-- Bazar -->
                                    <div class="col-6 col-md-2">
                                        <label class="form-label">Bazar</label>
                                        <select class="form-select" id="bazar">
                                            <option value="">Select Bazar</option>
                                            <option value="bera-bazar">Bera Bazar</option>
                                            <option value="central-bazar">Central Bazar</option>
                                            <option value="new-market">New Market</option>
                                            <option value="city-center">City Center</option>
                                        </select>
                                    </div>

                                    <!-- Search Button -->
                                    <div class="col-6 col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn search-btn w-100" id="locationSearchBtn">
                                            <i class="fas fa-search"></i>
                                            Search
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Main Search Input -->
                            <div class="search-input-group">
                                <div class="input-group">
                                    <input type="text" class="form-control main-search-input" name="keyword"
                                        id="search" placeholder="I am shopping for..." autocomplete="off">
                                    <button class="btn search-btn second-btn" type="submit">
                                        <i class="fas fa-search"></i>
                                        Find Products
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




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


<style>
    /* Main Header Background */
    header.bg-white {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37) !important;
    }

    /* Logo Area Styling */
    .logo-bar-area {
        background: rgba(255, 255, 255, 0.1) !important;
        backdrop-filter: blur(15px) !important;
        border-radius: 0 0 15px 15px !important;
        padding: 10px 0 !important;
    }

    /* Company Logo Styling */
    .logo-bar-area img {
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2)) !important;
        transition: transform 0.3s ease !important;
    }

    .logo-bar-area img:hover {
        transform: scale(1.05) !important;
    }

    /* Icons Container Styling */
    .logo-bar-area ul {
        background: rgba(255, 255, 255, 0.1) !important;
        backdrop-filter: blur(10px) !important;
        border-radius: 25px !important;
        padding: 10px 20px !important;
        margin: 0 !important;
    }

    /* Individual Icon Styling */
    .logo-bar-area li a {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.1) !important;
        border-radius: 50% !important;
        width: 50px !important;
        height: 50px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: all 0.3s ease !important;
        backdrop-filter: blur(5px) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
    }

    .logo-bar-area li a:hover {
        background: rgba(255, 255, 255, 0.2) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3) !important;
    }

    /* Phone Call Icon Styling */
    .phone1 {
        position: relative !important;
    }

    .phone1::before {
        content: '' !important;
        position: absolute !important;
        top: -5px !important;
        right: -5px !important;
        width: 12px !important;
        height: 12px !important;
        background: #e74c3c !important;
        border-radius: 50% !important;
        animation: pulse 2s infinite !important;
    }

    /* Chat Icon Styling */
    .lab.la-rocketchat {
        color: #ffffff !important;
        position: relative !important;
    }

    .lab.la-rocketchat::after {
        content: '' !important;
        position: absolute !important;
        top: -3px !important;
        right: -3px !important;
        width: 8px !important;
        height: 8px !important;
        background: #27ae60 !important;
        border-radius: 50% !important;
        animation: blink 1.5s infinite !important;
    }

    /* Language Switcher Styling */
    #lang-change .dropdown-toggle {
        background: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        border-radius: 25px !important;
        padding: 8px 15px !important;
        color: #ffffff !important;
        transition: all 0.3s ease !important;
    }

    #lang-change .dropdown-toggle:hover {
        background: rgba(255, 255, 255, 0.2) !important;
        transform: translateY(-2px) !important;
    }

    #lang-change .dropdown-menu {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(15px) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        border-radius: 15px !important;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1) !important;
    }

    #lang-change .dropdown-item {
        color: #333 !important;
        transition: all 0.3s ease !important;
    }

    #lang-change .dropdown-item:hover {
        background: rgba(102, 126, 234, 0.1) !important;
        transform: translateX(5px) !important;
    }

    /* Currency Switcher Styling */
    #currency-change .dropdown-toggle {
        background: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        border-radius: 25px !important;
        padding: 8px 15px !important;
        color: #ffffff !important;
        transition: all 0.3s ease !important;
    }

    #currency-change .dropdown-toggle:hover {
        background: rgba(255, 255, 255, 0.2) !important;
        transform: translateY(-2px) !important;
    }

    #currency-change .dropdown-menu {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(15px) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        border-radius: 15px !important;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1) !important;
    }

    /* Currency Icon Animation */
    .currency-icon {
        position: relative !important;
        display: inline-block !important;
    }

    .currency-icon .fa-coins {
        animation: rotate 3s linear infinite !important;
    }

    .currency-icon .fa-dollar-sign {
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        font-size: 0.8em !important;
    }

    /* Theme Change Option Styling */
    .las.la-eye-dropper {
        color: #ffffff !important;
        transition: all 0.3s ease !important;
    }

    .las.la-eye-dropper:hover {
        color: #f39c12 !important;
        transform: rotate(15deg) !important;
    }

    /* Category Menu Icon Styling */
    .category-menu-icon-box .dropdown-toggle {
        background: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        transition: all 0.3s ease !important;
    }

    .category-menu-icon-box .dropdown-toggle:hover {
        background: rgba(255, 255, 255, 0.2) !important;
        transform: scale(1.05) !important;
    }

    /* Sticky Header Effect */
    header.sticky-top {
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        background: rgba(102, 126, 234, 0.8) !important;
        transition: all 0.3s ease !important;
    }

    /* Animations */
    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(1.2);
            opacity: 0.7;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    @keyframes blink {

        0%,
        50% {
            opacity: 1;
        }

        51%,
        100% {
            opacity: 0;
        }
    }

    @keyframes rotate {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .logo-bar-area {
            padding: 5px 0 !important;
        }

        .logo-bar-area ul {
            padding: 5px 10px !important;
            gap: 10px !important;
        }

        .logo-bar-area li a {
            width: 40px !important;
            height: 40px !important;
        }
    }

    /* Hover Category Menu Styling */
    .hover-category-menu {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(15px) !important;
        border-radius: 0 0 15px 15px !important;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1) !important;
    }

    /* Additional Visual Enhancements */
    .logo-bar-area::before {
        content: '' !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        height: 2px !important;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent) !important;
        animation: shimmer 2s infinite !important;
    }

    @keyframes shimmer {
        0% {
            transform: translateX(-100%);
        }

        100% {
            transform: translateX(100%);
        }
    }
</style>


<style>
    /* Find Products */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }

    .location-search-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 15px 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
        margin-top: -90px;
    }

    .search-card {
        background: white;
        border-radius: 25px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        border: none;
        overflow: hidden;
        position: relative;
    }

    .search-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--primary-gradient);
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 25px 30px;
        border-radius: 0;
    }

    .search-title {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .search-title i {
        margin-right: 15px;
        font-size: 28px;
        animation: pulse 2s infinite;
    }

    .card-body {
        padding: 40px;
    }

    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-select,
    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 15px;
        padding: 15px 20px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .form-select:focus,
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        background: white;
        transform: translateY(-2px);
    }

    .form-select:hover,
    .form-control:hover {
        border-color: #667eea;
        background: white;
    }

    .search-input-group {
        position: relative;
        margin-top: 30px;
    }

    .main-search-input {
        border: 3px solid #e9ecef;
        border-radius: 20px;
        padding: 20px 25px;
        font-size: 18px;
        background: #f8f9fa;
        transition: all 0.3s ease;
    }

    .main-search-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        background: white;
        transform: translateY(-3px);
        padding-top: 50px;
    }

    .search-btn {
        background: var(--primary-gradient);
        border: none;
        border-radius: 20px;
        padding: 20px 40px;
        color: white;
        font-weight: 700;
        font-size: 16px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .search-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        background: var(--secondary-gradient);
    }

    .search-btn i {
        margin-right: 10px;
        font-size: 18px;
    }


    .location-tag {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 2px solid #dee2e6;
        border-radius: 25px;
        padding: 8px 20px;
        margin: 5px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        color: #495057;
    }

    .location-tag:hover {
        background: var(--primary-gradient);
        color: white;
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .location-filters {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        border: 2px solid #e9ecef;
    }

    .filter-title {
        color: #495057;
        font-weight: 700;
        margin-bottom: 25px;
        font-size: 18px;
        display: flex;
        align-items: center;
    }

    .filter-title i {
        margin-right: 10px;
        color: #667eea;
    }

    /* Animations */
    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeInUp 0.8s ease-out;
    }

    /* Loading Animation */
    .loading {
        position: relative;
    }

    .loading::after {
        content: "";
        position: absolute;
        top: 50%;
        right: 20px;
        width: 20px;
        height: 20px;
        border: 3px solid #f3f3f3;
        border-radius: 50%;
        border-top: 3px solid #667eea;
        animation: spin 1s linear infinite;
        transform: translateY(-50%);
    }

    @keyframes spin {
        0% {
            transform: translateY(-50%) rotate(0deg);
        }

        100% {
            transform: translateY(-50%) rotate(360deg);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .card-body {
            padding: 25px;
        }

        .search-title {
            font-size: 20px;
        }

        .main-search-input {
            padding: 15px 20px;
            font-size: 16px;
        }

        .search-btn {
            padding: 15px 25px;
            font-size: 14px;
        }

        .location-filters {
            padding: 20px;
        }

        .location-search-section {
            margin-top: 0px !important;
        }
    }

    /* Success State */
    .form-select.success,
    .form-control.success {
        border-color: #28a745;
        background: #f8fff9;
    }

    .form-select.success:focus,
    .form-control.success:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.15);
    }

    #locationSearchForm button.second-btn {
        padding: 5px;
        margin-left: 4px;
    }

    #locationSearchForm input.main-search-input {
        border-radius: 14px;
        padding-right: 4px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Location hierarchy data
        const locationData = {
            divisions: {
                'rajshahi': 'Rajshahi',
                'dhaka': 'Dhaka',
                'chittagong': 'Chittagong',
                'khulna': 'Khulna',
                'sylhet': 'Sylhet',
                'barisal': 'Barisal',
                'rangpur': 'Rangpur',
                'mymensingh': 'Mymensingh'
            },
            zillas: {
                'rajshahi': ['Pabna', 'Natore', 'Sirajganj', 'Bogura', 'Joypurhat'],
                'dhaka': ['Dhaka', 'Faridpur', 'Gazipur', 'Gopalganj', 'Kishoreganj'],
                'chittagong': ['Chittagong', 'Cox\'s Bazar', 'Rangamati', 'Bandarban'],
                'khulna': ['Khulna', 'Jessore', 'Satkhira', 'Bagerhat']
            },
            upozilas: {
                'pabna': ['Bera', 'Santhia', 'Faridpur', 'Ishwardi', 'Atghoria'],
                'natore': ['Natore Sadar', 'Singra', 'Baraigram', 'Bagatipara'],
                'dhaka': ['Dhanmondi', 'Gulshan', 'Mohammadpur', 'Tejgaon']
            }
        };

        // Get form elements
        const divisionSelect = document.getElementById('division');
        const zillaSelect = document.getElementById('zilla');
        const upozillaSelect = document.getElementById('upozilla');
        const unionSelect = document.getElementById('union');
        const bazarSelect = document.getElementById('bazar');
        const searchBtn = document.getElementById('locationSearchBtn');
        const mainForm = document.getElementById('locationSearchForm');

        // Division change handler
        divisionSelect.addEventListener('change', function() {
            const selectedDivision = this.value;

            // Reset dependent dropdowns
            resetSelect(zillaSelect, 'Select Zilla');
            resetSelect(upozillaSelect, 'Select Upozilla');
            resetSelect(unionSelect, 'Select Union');
            resetSelect(bazarSelect, 'Select Bazar');

            if (selectedDivision && locationData.zillas[selectedDivision]) {
                populateSelect(zillaSelect, locationData.zillas[selectedDivision]);
                zillaSelect.disabled = false;
                addSuccessClass(divisionSelect);
            } else {
                zillaSelect.disabled = true;
                removeSuccessClass(divisionSelect);
            }
        });

        // Zilla change handler
        zillaSelect.addEventListener('change', function() {
            const selectedZilla = this.value.toLowerCase();

            // Reset dependent dropdowns
            resetSelect(upozillaSelect, 'Select Upozilla');
            resetSelect(unionSelect, 'Select Union');
            resetSelect(bazarSelect, 'Select Bazar');

            if (selectedZilla && locationData.upozilas[selectedZilla]) {
                populateSelect(upozillaSelect, locationData.upozilas[selectedZilla]);
                upozillaSelect.disabled = false;
                addSuccessClass(zillaSelect);
            } else {
                upozillaSelect.disabled = true;
                removeSuccessClass(zillaSelect);
            }
        });

        // Upozilla change handler
        upozillaSelect.addEventListener('change', function() {
            if (this.value) {
                addSuccessClass(this);
                // Enable union dropdown
                unionSelect.disabled = false;
            } else {
                removeSuccessClass(this);
                unionSelect.disabled = true;
            }
        });

        // Union change handler
        unionSelect.addEventListener('change', function() {
            if (this.value) {
                addSuccessClass(this);
                // Enable bazar dropdown
                bazarSelect.disabled = false;
            } else {
                removeSuccessClass(this);
                bazarSelect.disabled = true;
            }
        });

        // Bazar change handler
        bazarSelect.addEventListener('change', function() {
            if (this.value) {
                addSuccessClass(this);
            } else {
                removeSuccessClass(this);
            }
        });

        // Search button click handler
        searchBtn.addEventListener('click', function() {
            this.classList.add('loading');

            // Simulate API call
            setTimeout(() => {
                this.classList.remove('loading');

                // Show success message or redirect
                const selectedLocation = getSelectedLocation();
                if (selectedLocation.division) {
                    alert(
                        `Searching products in: ${selectedLocation.division}${selectedLocation.zilla ? ' > ' + selectedLocation.zilla : ''}${selectedLocation.upozilla ? ' > ' + selectedLocation.upozilla : ''}`
                    );
                } else {
                    alert('Please select at least a division to search.');
                }
            }, 1500);
        });

        // Popular location tags
        document.querySelectorAll('.location-tag').forEach(tag => {
            tag.addEventListener('click', function() {
                const location = this.textContent.toLowerCase();

                // Auto-select division based on popular location
                if (location === 'dhaka') {
                    divisionSelect.value = 'dhaka';
                    divisionSelect.dispatchEvent(new Event('change'));
                } else if (location === 'chittagong') {
                    divisionSelect.value = 'chittagong';
                    divisionSelect.dispatchEvent(new Event('change'));
                } else if (location === 'rajshahi') {
                    divisionSelect.value = 'rajshahi';
                    divisionSelect.dispatchEvent(new Event('change'));
                }

                // Add visual feedback
                this.style.background = 'var(--success-gradient)';
                this.style.color = 'white';
                this.style.transform = 'translateY(-2px)';

                setTimeout(() => {
                    this.style.background = '';
                    this.style.color = '';
                    this.style.transform = '';
                }, 2000);
            });
        });

        // Helper functions
        function resetSelect(selectElement, placeholder) {
            selectElement.innerHTML = `<option value="">${placeholder}</option>`;
            selectElement.disabled = true;
            removeSuccessClass(selectElement);
        }

        function populateSelect(selectElement, options) {
            options.forEach(option => {
                const optionElement = document.createElement('option');
                optionElement.value = option.toLowerCase();
                optionElement.textContent = option;
                selectElement.appendChild(optionElement);
            });
        }

        function addSuccessClass(element) {
            element.classList.add('success');
        }

        function removeSuccessClass(element) {
            element.classList.remove('success');
        }

        function getSelectedLocation() {
            return {
                division: divisionSelect.options[divisionSelect.selectedIndex].text,
                zilla: zillaSelect.value ? zillaSelect.options[zillaSelect.selectedIndex].text : '',
                upozilla: upozillaSelect.value ? upozillaSelect.options[upozillaSelect.selectedIndex].text : '',
                union: unionSelect.value ? unionSelect.options[unionSelect.selectedIndex].text : '',
                bazar: bazarSelect.value ? bazarSelect.options[bazarSelect.selectedIndex].text : ''
            };
        }

        // Initialize disabled states
        zillaSelect.disabled = true;
        upozillaSelect.disabled = true;
        unionSelect.disabled = true;
        bazarSelect.disabled = true;
    });
</script>
