<div class="aiz-sidebar-wrap">
    <div class="aiz-sidebar left c-scrollbar">

        @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
            <div class="aiz-side-nav-logo-wrap">
                <a href="{{ route('Distributor.dashboard') }}" class="d-block text-left">
                    @if (get_setting('system_logo_white') != null)
                        <img class="mw-100" src="{{ uploaded_asset(get_setting('system_logo_white')) }}" class="brand-icon" alt="{{ get_setting('site_name') }}">
                    @else
                        <img class="mw-100" src="{{ static_asset('assets/img/logo.png') }}" class="brand-icon" alt="{{ get_setting('site_name') }}">
                    @endif
                </a>
            </div>
        @endif

        <div class="aiz-side-nav-wrap">
            <div class="px-3 mb-3 position-relative">
                <input class="form-control bg-transparent rounded-2 form-control-sm text-white fs-14" type="text" name="" placeholder="{{ translate('Search in menu') }}" id="menu-search" onkeyup="menuSearch()">
            </div>
            <ul class="aiz-side-nav-list" id="main-menu" data-toggle="aiz-side-menu">

                <!-- Dashboard -->
                @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.dashboard') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- Dashboard Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('Dashboard') }}</span>
                        </a>
                    </li>
                @endif

                <!-- Order Now -->
                @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.allproducts') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- Order Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('Order Now') }}</span>
                        </a>
                    </li>
                @endif

                <!-- All Orders -->
                @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.orders.list') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- All Orders Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('All Orders') }}</span>
                        </a>
                    </li>
                @endif

                <!-- Create Agent -->
                {{-- @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.agent.create') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- Create Agent Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('Create Agent') }}</span>
                        </a>
                    </li>
                @endif --}}

                <!-- Create Employee -->
                {{-- @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.employee') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- Create Employee Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('Create Employee') }}</span>
                        </a>
                    </li>
                @endif --}}

                <!-- Agent Order -->
                {{-- @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.dis.agent.list') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- Agent Order Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('Agent Order') }}</span>
                        </a>
                    </li>
                @endif --}}

                <!-- In Processing -->
                @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.orders.processshow') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- In Processing Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('In Processing') }}</span>
                        </a>
                    </li>
                @endif

                <!-- Agent List -->
                {{-- @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.agents') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- Agent List Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('Agent List') }}</span>
                        </a>
                    </li>
                @endif --}}

                <!-- Paid History -->
                @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.paid.history') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- Paid History Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('Paid History') }}</span>
                        </a>
                    </li>
                @endif

                <!-- Distributor List -->
                {{-- @if ((auth('employee')->check() && in_array(10, $permissions)) || (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.distributor') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- Distributor List Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('Distributor List') }}</span>
                        </a>
                    </li>
                @endif --}}

                <!-- Profile -->
                @if ( (auth()->check() && auth()->user()->user_type === 'Distributor'))
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('Distributor.profile') }}" class="aiz-side-nav-link">
                            <div class="aiz-side-nav-icon">
                                <!-- Profile Icon SVG -->
                            </div>
                            <span class="aiz-side-nav-text">{{ translate('Profile') }}</span>
                        </a>
                    </li>
                @endif

            </ul>
        </div>
    </div>
</div>
