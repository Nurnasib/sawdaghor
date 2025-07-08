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
    <div class="position-relative logo-bar-area z-1" style="padding-top:5px; padding-bottom:5px;">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <!-- Left Part: Logo & Menu -->
                <div class="col-auto col-xl-3 pl-0 pr-3 d-flex align-items-center">
                    <a class="d-block py-10px mr-3 ml-0" href="{{ route('home') }}">
                        @php $header_logo = get_setting('header_logo'); @endphp
                        @if ($header_logo != null)
                            <img src="{{ uploaded_asset($header_logo) }}" alt="{{ env('APP_NAME') }}" class="mw-100"
                                style="height:40px; width:auto;">
                        @else
                            <img src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}"
                                class="mw-100" style="height:40px; width:auto;">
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
                <!-- Rest of your header code unchanged -->


                <!-- Right Part: Icons -->
                <ul class="d-flex align-items-center mb-0 ml-auto" style="padding-left: 0;">
                    <!-- Search Icon -->
                    <li style="list-style: none; margin-left: 5px; position: relative;">
                        <a href="#" style="color: white;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </a>
                    </li>

                    <!-- Phone Icon -->
                    <li style="list-style: none; margin-left: 15px;">
                        <a href="#" style="color: white;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M22 16.92V21a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 1 4.18 2 2 0 0 1 3 2h4.09a2 2 0 0 1 2 1.72c.12.91.37 1.8.72 2.65a2 2 0 0 1-.45 2.11l-1.27 1.27a16.07 16.07 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.85.35 1.74.6 2.65.72a2 2 0 0 1 1.72 2z">
                                </path>
                            </svg>
                        </a>
                    </li>

                    <!-- Cart Icon with Red Badge -->
                    <li style="list-style: none; margin-left: 15px; position: relative;">
                        <a href="#" style="color: white; position: relative;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            <!-- Red Badge -->
                            <span
                                style="position: absolute; top: -5px; right: -8px; background: red; color: white; border-radius: 50%; font-size: 11px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;">
                                0
                            </span>
                        </a>
                    </li>
                </ul>



                <!-- Optional Cart Icon -->
                <div class="d-none align-self-stretch ml-3 mr-0" data-hover="dropdown">
                    <div class="nav-cart-box dropdown h-100" id="cart_items">
                        @include('frontend.partials.cart')
                    </div>
                </div>
            </div>
        </div>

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
                            <div class="search-bar-container">
                                <form class="search-bar-form" action="#" method="GET">
                                    <i class="fas fa-search search-icon"></i>
                                    <input type="text" class="search-input" name="keyword"
                                        placeholder="I am shopping for...">
                                    <button type="submit" class="search-button">Search</button>
                                </form>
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
    /* nav 2 */

    .search-bar-container {
        max-width: 800px;
        margin: 20px auto;
        padding: 0 20px;
    }

    .search-bar-form {
        position: relative;
        display: flex;
        align-items: center;
        background-color: #1a1a1a;
        border-radius: 50px;
        padding: 4px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .search-icon {
        position: absolute;
        left: 24px;
        color: #9ca3af;
        font-size: 18px;
        pointer-events: none;
        z-index: 2;
    }

    .search-input {
        flex: 1;
        padding: 14px 20px 14px 50px;
        border: none;
        background: transparent;
        color: white;
        font-size: 16px;
        outline: none;
        border-radius: 50px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .search-input::placeholder {
        color: #9ca3af;
        font-weight: 400;
    }

    .search-input:focus {
        outline: none;
    }

    .search-button {
        background-color: #f97316;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        white-space: nowrap;
        transition: all 0.3s ease;
        margin-left: 8px;
        cursor: pointer;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .search-button:hover {
        background-color: #ea580c;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.4);
    }

    .search-button:active {
        transform: translateY(0);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .search-bar-container {
            margin: 15px auto;
            padding: 0 15px;
        }

        .search-input {
            font-size: 14px;
            padding: 12px 16px 12px 45px;
        }

        .search-button {
            padding: 10px 20px;
            font-size: 13px;
        }

        .search-icon {
            left: 20px;
            font-size: 16px;
        }
    }

    @media (max-width: 480px) {
        .search-bar-form {
            padding: 3px;
        }

        .search-input {
            padding: 10px 12px 10px 40px;
        }

        .search-button {
            padding: 8px 16px;
            margin-left: 5px;
        }
    }
</style>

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
    /* find location */
    /* Reset and Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        line-height: 1.6;
        color: #333;
    }

    /* Container and Grid System */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -15px;
    }

    .justify-content-center {
        justify-content: center;
    }

    .col-12 {
        width: 100%;
        padding: 0 15px;
    }

    .col-6 {
        width: 50%;
        padding: 0 15px;
    }

    .col-md-2 {
        width: 16.666667%;
        padding: 0 15px;
    }

    .g-4>* {
        margin-bottom: 1.5rem;
    }

    .d-flex {
        display: flex;
    }

    .align-items-end {
        align-items: flex-end;
    }

    .w-100 {
        width: 100%;
    }

    /* Main Section */
    .location-search-section {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 0;
        position: relative;
    }

    .location-search-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        pointer-events: none;
    }

    /* Card Styles */
    .search-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
        position: relative;
    }

    .card-header {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: white;
        padding: 30px;
        text-align: center;
        border-bottom: none;
    }

    .search-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    .search-title i {
        font-size: 2.2rem;
        color: #fbbf24;
    }

    .card-body {
        padding: 40px;
    }

    /* Location Filters */
    .location-filters {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 40px;
        border: 1px solid rgba(148, 163, 184, 0.2);
    }

    .filter-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .filter-title i {
        color: #6366f1;
    }

    /* Form Elements */
    .form-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .form-select {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        background: white;
        font-size: 1rem;
        color: #374151;
        transition: all 0.3s ease;
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 12px center;
        background-repeat: no-repeat;
        background-size: 16px;
        padding-right: 40px;
    }

    .form-select:focus {
        outline: none;
        border-color: #f97316;
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        transform: translateY(-2px);
    }

    .form-select:hover {
        border-color: #d1d5db;
        transform: translateY(-1px);
    }

    /* Search Button */
    .search-btn {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(249, 115, 22, 0.3);
    }

    .search-btn:hover {
        background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(249, 115, 22, 0.4);
    }

    .search-btn:active {
        transform: translateY(0);
    }

    /* Main Search Bar */
    .search-bar-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .search-bar-form {
        position: relative;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 50px;
        padding: 6px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 24px;
        color: #94a3b8;
        font-size: 18px;
        pointer-events: none;
        z-index: 2;
    }

    .search-input {
        flex: 1;
        padding: 16px 20px 16px 55px;
        border: none;
        background: transparent;
        color: white;
        font-size: 16px;
        outline: none;
        border-radius: 50px;
        font-family: inherit;
    }

    .search-input::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .search-input:focus {
        outline: none;
    }

    .search-button {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: white;
        border: none;
        padding: 14px 28px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 15px;
        white-space: nowrap;
        transition: all 0.3s ease;
        margin-left: 8px;
        cursor: pointer;
        font-family: inherit;
        box-shadow: 0 4px 15px rgba(249, 115, 22, 0.4);
    }

    .search-button:hover {
        background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(249, 115, 22, 0.5);
    }

    .search-button:active {
        transform: translateY(0);
    }

    /* Animation */
    .animate-fade-in {
        animation: fadeInUp 0.8s ease-out;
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

    /* Responsive Design */
    @media (max-width: 1024px) {
        .col-md-2 {
            width: 33.333333%;
        }
    }

    @media (max-width: 768px) {
        .location-search-section {
            padding: 40px 0;
        }

        .search-title {
            font-size: 2rem;
        }

        .card-body {
            padding: 25px;
        }

        .location-filters {
            padding: 20px;
        }

        .col-md-2 {
            width: 50%;
        }

        .col-6 {
            width: 100%;
        }

        .search-bar-container {
            margin: 15px auto;
            padding: 0 15px;
        }

        .search-input {
            font-size: 14px;
            padding: 14px 16px 14px 50px;
        }

        .search-button {
            padding: 12px 24px;
            font-size: 14px;
        }

        .search-icon {
            left: 20px;
            font-size: 16px;
        }
    }

    @media (max-width: 480px) {
        .search-title {
            font-size: 1.5rem;
            flex-direction: column;
            gap: 10px;
        }

        .card-header {
            padding: 20px;
        }

        .card-body {
            padding: 20px;
        }

        .location-filters {
            padding: 15px;
        }

        .search-bar-form {
            padding: 4px;
        }

        .search-input {
            padding: 12px 12px 12px 45px;
            font-size: 14px;
        }

        .search-button {
            padding: 10px 20px;
            margin-left: 5px;
            font-size: 13px;
        }

        .search-icon {
            left: 18px;
            font-size: 15px;
        }
    }
</style>

{{-- <style>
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

    /* .search-input-group {
        position: relative;
        margin-top: 30px;
    } */

    /* .main-search-input {
        border: 3px solid #e9ecef;
        border-radius: 20px;
        padding: 20px 25px;
        font-size: 18px;
        background: #f8f9fa;
        transition: all 0.3s ease;
    } */

    /* .main-search-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        background: white;
        transform: translateY(-3px);
        padding-top: 50px;
    } */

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

        /* .main-search-input {
            padding: 15px 20px;
            font-size: 16px;
        } */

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

    /*
    #locationSearchForm button.second-btn {
        padding: 5px;
        margin-left: 4px;
    } */

    /* #locationSearchForm input.main-search-input {
        border-radius: 14px;
        padding-right: 4px;
    } */

    @media (max-width: 768px) {
        .custom-icon-list li {
            margin-left: 10px !important;
        }

        .custom-icon-list svg {
            height: 22px;
        }
    }
</style> --}}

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
