<style>
    /* General container styling */
    .aiz-category-menu {
        padding: 0;
        margin: 0 auto;
        max-width: 100%;
    }

    /* Category slider container */
    .category-slider-container {
        overflow-x: auto;
        white-space: nowrap;
        padding-bottom: 10px;
        scrollbar-width: none;
        /* Remove default scrollbar for Firefox */
        -ms-overflow-style: none;
        /* Remove default scrollbar for IE and Edge */
    }

    .category-slider-container::-webkit-scrollbar {
        display: none;
        /* Remove default scrollbar for WebKit-based browsers */
    }

    /* Category slider */
    .category-slider {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start;
        align-items: center;
        gap: 15px;
        padding: 15px 0;
    }

    .category-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 15px;
    }

    .category-item {
        width: calc(100% / 6 - 15px);
        /* Ensures 6 categories per row */
        text-align: center;
    }

    .category-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .cat-image {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 4px 4px 0 0;
    }

    .cat-name {
        font-size: 14px;
        color: #333;
        padding: 8px;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

@extends('frontend.layouts.app')

@section('content')
    {{-- Categories , Sliders . Today's deal --}}
    <div class="home-banner-area mb-4 pt-3 pl-1">
        <div class="container">
            <div class="row gutters-10 position-relative">


                @php
                    $num_todays_deal = count($todays_deal_products);
                @endphp

                <div class="@if ($num_todays_deal > 0) col-lg-12 @else col-lg-12 @endif">
                    @if (get_setting('home_slider_images') != null)
                        <div class="aiz-carousel dots-inside-bottom mobile-img-auto-height" data-arrows="true" data-dots="true"
                            data-autoplay="true">
                            @php $slider_images = json_decode(get_setting('home_slider_images'), true);  @endphp
                            @foreach ($slider_images as $key => $value)
                                <div class="carousel-box"
                                    style="border-radius: 100px; overflow: hidden; width: 100%; max-height: 315px;">
                                    <a href="{{ json_decode(get_setting('home_slider_links'), true)[$key] }}">
                                        <img class="d-block mw-100 img-fit shadow-sm"
                                            style="border-radius: 6px; width: 100%; height: auto; object-fit: cover;"
                                            src="{{ uploaded_asset($slider_images[$key]) }}"
                                            alt="{{ env('APP_NAME') }} promo"
                                            @if (count($featured_categories) == 0) height="457"
            @else
            height="315" @endif
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    {{-- @if (count($featured_categories) > 0)
                        <ul class="list-unstyled mb-0 row gutters-5">
                            @foreach ($featured_categories as $key => $category)
                                <li class="minw-0 col-4 col-md mt-3">
                                    <a href="{{ route('products.category', $category->slug) }}" class="d-block rounded bg-white p-2 text-reset shadow-sm">
                                        <img
                                            src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                            data-src="{{ uploaded_asset($category->banner) }}"
                                            alt="{{ $category->getTranslation('name') }}"
                                            class="lazyload img-fit"
                                            height="78"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';"
                                        >
                                        <div class="text-truncate fs-12 fw-600 mt-2 opacity-70">{{ $category->getTranslation('name') }}</div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif --}}
                </div>

                @if ($num_todays_deal > 0)
                    <div class="col-lg-2 order-3 mt-3 mt-lg-0">
                        <div class="bg-white rounded shadow-sm">
                            <div class="bg-soft-primary rounded-top p-3 d-flex align-items-center justify-content-center">
                                <span class="fw-600 fs-16 mr-2 text-truncate">
                                    {{ translate('Todays Deal') }}
                                </span>
                                <span class="badge badge-primary badge-inline">{{ translate('Hot') }}</span>
                            </div>
                            <div class="c-scrollbar-light overflow-auto h-lg-400px p-2 bg-primary rounded-bottom">
                                <div class="gutters-5 lg-no-gutters row row-cols-2 row-cols-lg-1">
                                    @foreach ($todays_deal_products as $key => $product)
                                        @if ($product != null)
                                            <div class="col mb-2">
                                                <a href="{{ route('product', $product->slug) }}"
                                                    class="d-block p-2 text-reset bg-white h-100 rounded">
                                                    <div class="row gutters-5 align-items-center">
                                                        <div class="col-xxl">
                                                            <div class="img">
                                                                <img class="lazyload img-fit h-140px h-lg-80px"
                                                                    src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                                    data-src="{{ uploaded_asset($product->thumbnail_img) }}"
                                                                    alt="{{ $product->getTranslation('name') }}"
                                                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl">
                                                            <div class="fs-16">
                                                                <span
                                                                    class="d-block text-primary fw-600">{{ home_discounted_base_price($product) }}</span>
                                                                @if (home_base_price($product) != home_discounted_base_price($product))
                                                                    <del
                                                                        class="d-block opacity-70">{{ home_base_price($product) }}</del>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .home-banner-area {
            margin-top: -130px;
        }
    </style>
    {{-- Banner section 1 --}}
    {{-- @if (get_setting('home_banner1_images') != null)
    <div class="mb-4">
        <div class="container">
            <div class="row gutters-10">
                @php $banner_1_imags = json_decode(get_setting('home_banner1_images')); @endphp
                @foreach ($banner_1_imags as $key => $value)
                    <div class="col-xl col-md-6">
                        <div class="mb-3 mb-lg-0 ">
                            <a href="{{ json_decode(get_setting('home_banner1_links'), true)[$key] }}" class="d-block text-reset">
                                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ uploaded_asset($banner_1_imags[$key]) }}" alt="{{ env('APP_NAME') }} promo" class="img-fluid lazyload w-100">
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif --}}


    {{-- Flash Deal --}}
    @php
        $flash_deal = \App\Models\FlashDeal::where('status', 1)->where('featured', 1)->first();
    @endphp
    @if (
        $flash_deal != null &&
            strtotime(date('Y-m-d H:i:s')) >= $flash_deal->start_date &&
            strtotime(date('Y-m-d H:i:s')) <= $flash_deal->end_date)
        <section class="mb-4 ">
            <div class="container">
                <div class="px-2 py-4 px-md-4 py-md-3 bg-white shadow-sm rounded">

                    <div class="d-flex flex-wrap mb-3 align-items-baseline border-bottom">
                        <h3 class="h5 fw-700 mb-0">
                            <span
                                class="border-bottom border-primary border-width-2 pb-3 d-inline-block">{{ translate('Flash Sale') }}</span>
                        </h3>
                        <div class="aiz-count-down ml-auto ml-lg-3 align-items-center"
                            data-date="{{ date('Y/m/d H:i:s', $flash_deal->end_date) }}"></div>
                        <a href="{{ route('flash-deal-details', $flash_deal->slug) }}"
                            class="ml-auto mr-0 btn btn-primary btn-sm shadow-md w-100 w-md-auto">{{ translate('View More') }}</a>
                    </div>

                    <div class="aiz-carousel gutters-10 half-outside-arrow" data-items="6" data-xl-items="5"
                        data-lg-items="4" data-md-items="3" data-sm-items="2" data-xs-items="2" data-arrows='true'>
                        @foreach ($flash_deal->flash_deal_products->take(20) as $key => $flash_deal_product)
                            @php
                                $product = \App\Models\Product::find($flash_deal_product->product_id);
                            @endphp
                            @if ($product != null && $product->published != 0)
                                <div class="carousel-box">
                                    @include('frontend.partials.product_box_1', ['product' => $product])
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <style>
        .p-2 {
            width: 1110px;
        }
    </style>
    {{-- categories --}}
    <div class="container p-2 bg-white rounded shadow-lg">
        <div class="p-3 bg-soft-primary d-none d-lg-block rounded-top all-category position-relative text-left">
            <span class="fw-600 fs-16 mr-3">{{ translate('Categories') }}</span>
        </div>

        <div class="py-2 px-3">
            <div class="category-slider-container">
                @php
                    $categories = App\Models\Category::where('level', 0)
                        ->orderBy('order_level', 'desc')
                        ->take(12)
                        ->get();
                @endphp

                @foreach ($categories->chunk(6) as $chunk)
                    <div class="category-row">
                        @foreach ($chunk as $category)
                            <div class="category-item">
                                <a href="{{ route('products.category', $category->slug) }}" class="text-reset d-block">
                                    <img class="cat-image lazyload" src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                        data-src="{{ uploaded_asset($category->icon) }}"
                                        alt="{{ $category->getTranslation('name') }}"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                    <span class="cat-name">{{ $category->getTranslation('name') }}</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endforeach

                <div class="see-all-button">
                    <a href="{{ route('categories.all') }}">{{ translate('Show All Categories') }} &raquo;</a>
                </div>
            </div>
        </div>
    </div>

    <div id="section_shop" style="margin-top:20px;">

    </div>


    <div id="section_best_selling" style="margin-top:20px;">

    </div>
    <style>
        @media (min-width: 768px) {

            .h-md-210px,
            .size-md-210px {
                height: 150px;
            }
        }
    </style>
    <div id="section_newest">
        @if (count($newest_products) > 0)
            <section class="mb-4 mt-4">
                <div class="container">
                    <div class="px-2 py-4 px-md-4 py-md-3 bg-white shadow-sm rounded">
                        <div class="d-flex mb-3 align-items-baseline border-bottom">
                            <h3 class="h5 fw-700 mb-0">
                                <span class="border-bottom border-primary border-width-2 pb-3 d-inline-block">
                                    {{ translate('New Products') }}
                                </span>
                            </h3>
                        </div>
                        <div class="aiz-carousel gutters-10 half-outside-arrow" data-items="6" data-xl-items="5"
                            data-lg-items="4" data-md-items="3" data-sm-items="2" data-xs-items="2" data-rows="2"
                            data-arrows='true'>
                            @foreach ($newest_products as $key => $new_product)
                                <div class="carousel-box">
                                    @include('frontend.partials.product_box_1', [
                                        'product' => $new_product,
                                    ])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>


    {{-- <div class="category-slider-controls">
            <button id="slide-left">←</button>
            <button id="slide-right">→</button>
        </div> --}}
    {{-- <div class="container">
        <div class=" col-lg-12 position-static d-none d-lg-block">
            @include('frontend.partials.category_menu')
        </div>
    </div> --}}



    {{-- new product --}}






    {{-- Featured Section --}}
    <div id="section_featured">

    </div>



    <!-- Auction Product -->
    @if (addon_is_activated('auction'))
        <div id="auction_products">

        </div>
    @endif



    {{-- Banner Section 2 --}}
    @if (get_setting('home_banner2_images') != null)
        <div class="mb-4">
            <div class="container">
                <div class="row gutters-10">
                    @php $banner_2_imags = json_decode(get_setting('home_banner2_images')); @endphp
                    @foreach ($banner_2_imags as $key => $value)
                        <div class="col-xl col-md-6">
                            <div class="mb-3 mb-lg-0">
                                <a href="{{ json_decode(get_setting('home_banner2_links'), true)[$key] }}"
                                    class="d-block text-reset">
                                    <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                        data-src="{{ uploaded_asset($banner_2_imags[$key]) }}"
                                        alt="{{ env('APP_NAME') }} promo" class="img-fluid lazyload w-100">
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Category wise Products --}}
    <div id="section_home_categories">

    </div>




    {{-- Classified Product --}}
    @if (get_setting('classified_product') == 1)
        @php
            $classified_products = \App\Models\CustomerProduct::where('status', '1')
                ->where('published', '1')
                ->take(10)
                ->get();
        @endphp
        @if (count($classified_products) > 0)
            <section class="mb-4">
                <div class="container">
                    <div class="px-2 py-4 px-md-4 py-md-3 bg-white shadow-sm rounded">
                        <div class="d-flex mb-3 align-items-baseline border-bottom">
                            <h3 class="h5 fw-700 mb-0">
                                <span
                                    class="border-bottom border-primary border-width-2 pb-3 d-inline-block">{{ translate('Classified Ads') }}</span>
                            </h3>
                            <a href="{{ route('customer.products') }}"
                                class="ml-auto mr-0 btn btn-primary btn-sm shadow-md">{{ translate('View More') }}</a>
                        </div>
                        <div class="aiz-carousel gutters-10 half-outside-arrow" data-items="6" data-xl-items="5"
                            data-lg-items="4" data-md-items="3" data-sm-items="2" data-xs-items="2" data-arrows='true'>
                            @foreach ($classified_products as $key => $classified_product)
                                <div class="carousel-box">
                                    <div
                                        class="aiz-card-box border border-light rounded hov-shadow-md my-2 has-transition">
                                        <div class="position-relative">
                                            <a href="{{ route('customer.product', $classified_product->slug) }}"
                                                class="d-block">
                                                <img class="img-fit lazyload mx-auto h-140px h-md-210px"
                                                    src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                    data-src="{{ uploaded_asset($classified_product->thumbnail_img) }}"
                                                    alt="{{ $classified_product->getTranslation('name') }}"
                                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                            </a>
                                            <div class="absolute-top-left pt-2 pl-2">
                                                @if ($classified_product->conditon == 'new')
                                                    <span
                                                        class="badge badge-inline badge-success">{{ translate('new') }}</span>
                                                @elseif($classified_product->conditon == 'used')
                                                    <span
                                                        class="badge badge-inline badge-danger">{{ translate('Used') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="p-md-3 p-2 text-left">
                                            <div class="fs-15 mb-1">
                                                <span
                                                    class="fw-700 text-primary">{{ single_price($classified_product->unit_price) }}</span>
                                            </div>
                                            <h3 class="fw-600 fs-13 text-truncate-2 lh-1-4 mb-0 h-35px">
                                                <a href="{{ route('customer.product', $classified_product->slug) }}"
                                                    class="d-block text-reset">{{ $classified_product->getTranslation('name') }}</a>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif

    {{-- Banner Section 2 --}}
    @if (get_setting('home_banner3_images') != null)
        <div class="mb-4">
            <div class="container">
                <div class="row gutters-10">
                    @php $banner_3_imags = json_decode(get_setting('home_banner3_images')); @endphp
                    @foreach ($banner_3_imags as $key => $value)
                        <div class="col-xl col-md-6">
                            <div class="mb-3 mb-lg-0">
                                <a href="{{ json_decode(get_setting('home_banner3_links'), true)[$key] }}"
                                    class="d-block text-reset">
                                    <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                        data-src="{{ uploaded_asset($banner_3_imags[$key]) }}"
                                        alt="{{ env('APP_NAME') }} promo" class="img-fluid lazyload w-100">
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif



    {{-- Best Selling  --}}



    {{-- best seller --}}
    {{-- <div id="section_best_sellers">

    </div> --}}
    {{--  --}}


    {{-- Top 10 categories and Brands --}}
    @if (get_setting('top10_categories') != null || get_setting('top10_brands') != null)
        @php
            $col_section =
                get_setting('top10_categories') != null && get_setting('top10_brands') != null
                    ? 'col-lg-6'
                    : 'col-lg-12';
            $col_block =
                get_setting('top10_categories') != null && get_setting('top10_brands') != null
                    ? 'col-sm-6'
                    : 'col-xl-3 col-lg-4 col-sm-6';
            $branch_id = get_branch_id();
        @endphp
        <section class="mb-4">
            <div class="container">
                <div class="row gutters-10">
                    {{-- @if (get_setting('top10_categories') != null)
                        <div class="{{ $col_section }}">
                            <div class="d-flex mb-3 align-items-baseline border-bottom">
                                <h3 class="h5 fw-700 mb-0">
                                    <span
                                        class="border-bottom border-primary border-width-2 pb-3 d-inline-block">{{ translate('Top 10 Categories') }}</span>
                                </h3>
                                <a href="{{ route('categories.all') }}"
                                    class="ml-auto mr-0 btn btn-primary btn-sm shadow-md">{{ translate('View All Categories') }}</a>
                            </div>
                            <div class="row gutters-5">
                                @php $top10_categories = json_decode(get_setting('top10_categories')); @endphp
                                @foreach ($top10_categories as $key => $value)
                                    @php $category = \App\Models\Category::find($value); @endphp
                                    @if ($category != null)
                                        <div class="{{ $col_block }}">
                                            <a href="{{ route('products.category', $category->slug) }}"
                                                class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                                <div class="row align-items-center no-gutters">
                                                    <div class="col-3 text-center">
                                                        <img src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                            data-src="{{ uploaded_asset($category->banner) }}"
                                                            alt="{{ $category->getTranslation('name') }}"
                                                            class="img-fluid img lazyload h-60px"
                                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                                    </div>
                                                    <div class="col-7">
                                                        <div class="text-truncat-2 pl-3 fs-14 fw-600 text-left">
                                                            {{ $category->getTranslation('name') }}</div>
                                                    </div>
                                                    <div class="col-2 text-center">
                                                        <i class="la la-angle-right text-primary"></i>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif --}}
                    {{-- @if (get_setting('top10_brands') != null)
                    <div class="{{ $col_section }}">
                        <div class="d-flex mb-3 align-items-baseline border-bottom">
                            <h3 class="h5 fw-700 mb-0">
                                <span class="border-bottom border-primary border-width-2 pb-3 d-inline-block">{{ translate('Top 10 Brands') }}</span>
                            </h3>
                            <a href="{{ route('brands.all') }}" class="ml-auto mr-0 btn btn-primary btn-sm shadow-md">{{ translate('View All Brands') }}</a>
                        </div>
                        <div class="row gutters-5">
                            @php $top10_brands = json_decode(get_setting('top10_brands')); @endphp
                            @foreach ($top10_brands as $key => $value)
                                @php $brand = \App\Models\Brand::find($value); @endphp
                                @if ($brand != null)
                                    <div class="{{ $col_block }}">
                                        <a href="{{ route('products.brand', $brand->slug) }}" class="bg-white border d-block text-reset rounded p-2 hov-shadow-md mb-2">
                                            <div class="row align-items-center no-gutters">
                                                <div class="col-4 text-center">
                                                    <img
                                                        src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                        data-src="{{ uploaded_asset($brand->logo) }}"
                                                        alt="{{ $brand->getTranslation('name') }}"
                                                        class="img-fluid img lazyload h-60px"
                                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';"
                                                    >
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-truncate-2 pl-3 fs-14 fw-600 text-left">{{ $brand->getTranslation('name') }}</div>
                                                </div>
                                                <div class="col-2 text-center">
                                                    <i class="la la-angle-right text-primary"></i>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif --}}
                </div>
            </div>
        </section>
    @endif
    {{-- Brands --}}
    <section class="brand-section py-5 bg-light">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header d-flex flex-column flex-md-row justify-content-between align-items-center mb-5">
                <div class="title-wrapper mb-3 mb-md-0">
                    <h2 class="section-title h3 fw-700 text-dark mb-1">Featured Brands</h2>
                    <p class="text-muted mb-0">Discover top-rated brands in our collection</p>
                </div>
                <a href="{{ route('brands.all') }}" class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                    Explore All Brands <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>

            <!-- Brands Grid -->
            <div class="brand-grid">
                @php
                    $brands = App\Models\Brand::orderBy('name', 'asc')->take(6)->get();
                @endphp

                <div class="row g-4 justify-content-center">
                    @foreach ($brands as $brand)
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <a href="{{ route('products.brand', $brand->slug) }}"
                                class="brand-card d-block bg-white p-3 rounded-3 shadow-sm text-decoration-none transition-all hover:shadow-lg">
                                <div class="brand-logo-wrapper position-relative" style="padding-bottom: 100%;">
                                    <img class="lazyload position-absolute w-100 h-100 object-fit-contain"
                                        src="{{ static_asset('assets/img/placeholder-square.jpg') }}"
                                        data-src="{{ uploaded_asset($brand->logo) }}"
                                        alt="{{ $brand->getTranslation('name') }}" loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-square.jpg') }}';">
                                </div>
                                <div class="brand-name mt-3 text-center">
                                    <span class="fw-500 small">{{ $brand->getTranslation('name') }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    <section class="coverage-section py-5 bg-white">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header mb-5 text-center">
                <h2 class="section-title h3 fw-700 text-dark mb-2">Our Coverage Area</h2>
                <p class="text-muted mb-0">We deliver our products across Bangladesh</p>
            </div>

            <!-- Coverage Content -->
            <div class="coverage-content">
                <div class="row g-4 align-items-center">
                    <!-- Map Column -->
                    <div class="col-md-6">
                        <div class="map-wrapper rounded-3 overflow-hidden shadow-sm">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3646842.930635614!2d88.10017086858858!3d24.29438555650815!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30adaaed80e18ba7%3A0xf2d28e0c4e1fc6b!2sBangladesh!5e0!3m2!1sen!2sbd!4v1625552341324!5m2!1sen!2sbd"
                                class="w-100" height="400" style="border:0;" allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>
                    </div>

                    <!-- Text Content Column -->
                    <div class="col-md-6">
                        <div class="coverage-text ps-md-4">
                            <h3 class="h5 fw-600 mb-3">Serving All Major Cities &amp; Areas</h3>
                            <p class="text-muted mb-4">
                                Shawdagor provides nationwide coverage with reliable delivery services. We cover all major
                                cities
                                and their surrounding areas, ensuring your products reach you wherever you are in
                                Bangladesh.
                            </p>

                            <div class="covered-areas row g-3">
                                <div class="col-6">
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Dhaka City
                                        </li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Chittagong
                                        </li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Sylhet
                                        </li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Khulna
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-6">
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Rajshahi
                                        </li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Barishal
                                        </li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Rangpur
                                        </li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Mymensingh
                                        </li>
                                    </ul>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="achievement-section py-5 bg-light">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header mb-5 text-center">
                <h2 class="section-title h3 fw-700 text-dark mb-2">Our Achievements</h2>
                <p class="text-muted mb-0">Proudly serving Bangladesh with dedication</p>
            </div>

            <!-- Stats Grid -->
            <div class="row g-4 text-center">
                <!-- Warehouse Card -->
                <div class="col-6 col-md-3">
                    <div class="stat-card bg-white p-4 rounded-3 shadow-sm">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-warehouse fa-2x text-primary"></i>
                        </div>
                        <h3 class="stat-number display-6 fw-700 text-dark mb-1">26</h3>
                        <p class="text-muted mb-0">Warehouses</p>
                        <small class="text-muted">All Over Bangladesh</small>
                    </div>
                </div>

                <!-- Families Card -->
                <div class="col-6 col-md-3">
                    <div class="stat-card bg-white p-4 rounded-3 shadow-sm">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                        <h3 class="stat-number display-6 fw-700 text-dark mb-1">100K+</h3>
                        <p class="text-muted mb-0">Families Served</p>
                        <small class="text-muted">Happy Households</small>
                    </div>
                </div>

                <!-- Orders Card -->
                <div class="col-6 col-md-3">
                    <div class="stat-card bg-white p-4 rounded-3 shadow-sm">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-shipping-fast fa-2x text-primary"></i>
                        </div>
                        <h3 class="stat-number display-6 fw-700 text-dark mb-1">5M+</h3>
                        <p class="text-muted mb-0">Orders Delivered</p>
                        <small class="text-muted">Safely & On Time</small>
                    </div>
                </div>

                <!-- Savings Card -->
                <div class="col-6 col-md-3">
                    <div class="stat-card bg-white p-4 rounded-3 shadow-sm">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-wallet fa-2x text-primary"></i>
                        </div>
                        <h3 class="stat-number display-6 fw-700 text-dark mb-1">৳340M</h3>
                        <p class="text-muted mb-0">Customer Savings</p>
                        <small class="text-muted">Total Amount Saved</small>
                    </div>
                </div>
            </div>

            <!-- Additional Note -->
            <div class="text-center mt-5 pt-3">
                <p class="text-muted mb-0"><small>*Numbers updated till July 2023</small></p>
            </div>
        </div>
    </section>
    <section class="features-section py-5 bg-white">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header mb-5 text-center">
                <h2 class="section-title h3 fw-700 text-dark mb-2">Why Choose Us?</h2>
                <p class="text-muted mb-0">Experience the best in online shopping</p>
            </div>

            <!-- Features Grid -->
            <div class="row g-4">
                <!-- Product Variety -->
                <div class="col-6 col-md-3">
                    <div class="feature-card bg-light p-4 rounded-3 text-center h-100 transition-all hover-shadow">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                        </div>
                        <h3 class="display-6 fw-700 text-dark mb-2">15,000+</h3>
                        <p class="fw-500 mb-1">Products Available</p>
                        <small class="text-muted">Wide selection to choose from</small>
                    </div>
                </div>

                <!-- Cash on Delivery -->
                <div class="col-6 col-md-3">
                    <div class="feature-card bg-light p-4 rounded-3 text-center h-100 transition-all hover-shadow">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-money-check-alt fa-2x text-primary"></i>
                        </div>
                        <h3 class="display-6 fw-700 text-dark mb-2">0₺</h3>
                        <p class="fw-500 mb-1">Pay on Delivery</p>
                        <small class="text-muted">No upfront payment required</small>
                    </div>
                </div>

                <!-- Fast Delivery -->
                <div class="col-6 col-md-3">
                    <div class="feature-card bg-light p-4 rounded-3 text-center h-100 transition-all hover-shadow">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-clock fa-2x text-primary"></i>
                        </div>
                        <h3 class="display-6 fw-700 text-dark mb-2">1-Hour</h3>
                        <p class="fw-500 mb-1">Express Delivery</p>
                        <small class="text-muted">In selected areas</small>
                    </div>
                </div>

                <!-- Savings -->
                <div class="col-6 col-md-3">
                    <div class="feature-card bg-light p-4 rounded-3 text-center h-100 transition-all hover-shadow">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-tag fa-2x text-primary"></i>
                        </div>
                        <h3 class="display-6 fw-700 text-dark mb-2">Big</h3>
                        <p class="fw-500 mb-1">Savings Offers</p>
                        <small class="text-muted">Daily discounts & deals</small>
                    </div>
                </div>
            </div>

            <!-- CTA Button -->
            <div class="text-center mt-5">
                <a href="" class="btn btn-primary btn-lg px-5 rounded-pill">
                    Start Shopping Now <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>
    <section class="faq-section py-5 bg-dark text-white">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header mb-5 text-center">
                <h2 class="section-title h3 fw-bold text-light mb-2">Common Questions</h2>
                <p class="text-muted mb-0">Get answers to frequently asked questions</p>
            </div>

            <!-- FAQ Content -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">

                        <!-- Delivery Costs -->
                        <div class="accordion-item bg-dark border-bottom pb-3 mb-3">
                            <h3 class="accordion-header" id="heading1">
                                <button
                                    class="accordion-button collapsed bg-dark text-white d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#faq1"
                                    aria-expanded="false" aria-controls="faq1">
                                    <span class="me-3">How much do deliveries cost?</span>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-light">
                                    <p>The delivery fee across the country is in the table below:</p>
                                    <table class="table table-bordered text-white">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Orders below 400</th>
                                                <th>Orders above 400</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>Dhaka</strong></td>
                                                <td>49</td>
                                                <td>39</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Chattagram</strong></td>
                                                <td>29</td>
                                                <td>19</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jashore</strong></td>
                                                <td>29</td>
                                                <td>19</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Delivery Hours -->
                        <div class="accordion-item bg-dark border-bottom pb-3 mb-3">
                            <h3 class="accordion-header" id="heading2">
                                <button
                                    class="accordion-button collapsed bg-dark text-white d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#faq2"
                                    aria-expanded="false" aria-controls="faq2">
                                    <span class="me-3">What are your delivery hours?</span>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-light">
                                    <p>Our delivery hours vary by location. Please check our website for the most up-to-date
                                        information.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Refund Policy -->
                        <div class="accordion-item bg-dark border-bottom pb-3 mb-3">
                            <h3 class="accordion-header" id="heading3">
                                <button
                                    class="accordion-button collapsed bg-dark text-white d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#faq3"
                                    aria-expanded="false" aria-controls="faq3">
                                    <span class="me-3">What is your policy on refunds?</span>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-light">
                                    <p>We offer refunds within 7 days of purchase, subject to our terms and conditions.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing -->
                        <div class="accordion-item bg-dark border-bottom pb-3 mb-3">
                            <h3 class="accordion-header" id="heading4">
                                <button
                                    class="accordion-button collapsed bg-dark text-white d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#faq4"
                                    aria-expanded="false" aria-controls="faq4">
                                    <span class="me-3">What about the prices?</span>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-light">
                                    <p>Our prices are competitive and vary by product category. Visit our pricing page for
                                        details.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="corporate-section py-5  text-">
        <div class="container text-center ">
            <h2 class="fw-bold mb-3">Be part of the Shawdogor Family!</h2>

            <!-- Image -->
            <div class="mb-4">
                <img src="{{ asset('public\policy/family.jpg') }}" alt="Corporate Team" class="img-fluid rounded"
                    style="width: 1000px; height: 400px; border-radius: 100%; object-fit: cover;">
            </div>

            <!-- Corporate Details -->
            <div class="corporate-content p-4 border rounded">
                <h3 class="fw-bold">Corporate</h3>
                <p class="mb-3">Do you own a business? Become a corporate customer</p>

                <a href="#" class="btn btn-danger fw-bold px-4">FIND OUT MORE</a>
            </div>
        </div>
    </section>
    <section class="marketing-policy py-5 bg-dark text-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Marketing Policy</h2>
                <p class="text-muted">What we offer for our valued customers</p>
            </div>

            <div class="row justify-content-center">
                <!-- Row 1 -->
                <div class="col-md-5 mb-4">
                    <a href="#">
                        <div class="d-flex align-items-center policy-box p-4 bg-light text-dark rounded shadow-sm h-100">
                            <div class="icon-wrapper me-4">
                                <img src="{{ asset('public/policy/free_shopping.jpg') }}" class="policy-icon"
                                    alt="Free Shipping">
                            </div>
                            <div>
                                <h5 class="mb-1">FREE SHIPPING!</h5>
                                <p class="mb-0 text-muted">On Orders Over 3000 Taka.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-5 mb-4">
                    <a href="#">
                        <div class="d-flex align-items-center policy-box p-4 bg-light text-dark rounded shadow-sm h-100">
                            <div class="icon-wrapper me-4">
                                <img src="{{ asset('public/policy/policy.jpg') }}" class="policy-icon"
                                    alt="Exchange Policy">
                            </div>
                            <div>
                                <h5 class="mb-1">EXCHANGE POLICY</h5>
                                <p class="mb-0 text-muted">Fast & Hassle Free</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Center item -->
                <div class="col-md-6 mb-4">
                    <a href="#">
                        <div
                            class="d-flex align-items-center justify-content-center policy-box p-4 bg-light text-dark rounded shadow-sm">
                            <div class="icon-wrapper me-4">
                                <img src="{{ asset('public/policy/support.jpg') }}" class="policy-icon"
                                    alt="Online Support">
                            </div>
                            <div>
                                <h5 class="mb-1">ONLINE SUPPORT</h5>
                                <p class="mb-0 text-muted">24/7 Everyday</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Row 2 -->
                <div class="col-md-5 mb-4">
                    <a href="#">
                        <div class="d-flex align-items-center policy-box p-4 bg-light text-dark rounded shadow-sm h-100">
                            <div class="icon-wrapper me-4">
                                <img src="{{ asset('public/policy/point.jpg') }}" class="policy-icon"
                                    alt="Reward Points">
                            </div>
                            <div>
                                <h5 class="mb-1">REWARD POINTS</h5>
                                <p class="mb-0 text-muted">Earn 1% Cashback</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-5 mb-4">
                    <a href="#">
                        <div class="d-flex align-items-center policy-box p-4 bg-light text-dark rounded shadow-sm h-100">
                            <div class="icon-wrapper me-4">
                                <img src="{{ asset('public/policy/payment.jpg') }}" class="policy-icon"
                                    alt="Payment Method">
                            </div>
                            <div>
                                <h5 class="mb-1">PAYMENT METHOD</h5>
                                <p class="mb-0 text-muted">Credit Card, bKash & PayPal</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>


@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $.post('{{ route('home.section.featured') }}', {
                _token: '{{ csrf_token() }}'
            }, function(data) {
                $('#section_featured').html(data);
                AIZ.plugins.slickCarousel();
            });
            $.post('{{ route('home.section.best_selling') }}', {
                _token: '{{ csrf_token() }}'
            }, function(data) {
                $('#section_best_selling').html(data);
                AIZ.plugins.slickCarousel();
            });
            $.post('{{ route('home.section.shop') }}', {
                _token: '{{ csrf_token() }}'
            }, function(data) {
                $('#section_shop').html(data);
                AIZ.plugins.slickCarousel();
            });
            $.post('{{ route('home.section.auction_products') }}', {
                _token: '{{ csrf_token() }}'
            }, function(data) {
                $('#auction_products').html(data);
                AIZ.plugins.slickCarousel();
            });
            $.post('{{ route('home.section.home_categories') }}', {
                _token: '{{ csrf_token() }}'
            }, function(data) {
                $('#section_home_categories').html(data);
                AIZ.plugins.slickCarousel();
            });
            $.post('{{ route('home.section.best_sellers') }}', {
                _token: '{{ csrf_token() }}'
            }, function(data) {
                $('#section_best_sellers').html(data);
                AIZ.plugins.slickCarousel();
            });
        });
    </script>


    {{-- <script>
 document.addEventListener("DOMContentLoaded", function () {
    const slider = document.querySelector('.category-slider');
    const sliderContainer = document.querySelector('.category-slider-container');
    const slideLeft = document.getElementById('slide-left');
    const slideRight = document.getElementById('slide-right');

    let isDragging = false;
    let startX, scrollLeft;

    // Add event listeners for dragging
    slider.addEventListener('mousedown', (e) => {
        isDragging = true;
        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;
    });

    slider.addEventListener('mouseleave', () => {
        isDragging = false;
    });

    slider.addEventListener('mouseup', () => {
        isDragging = false;
    });

    slider.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        e.preventDefault();
        const x = e.pageX - slider.offsetLeft;
        const walk = (x - startX) * 3; // Adjust the speed of the drag
        slider.scrollLeft = scrollLeft - walk;
    });

    // Add event listeners for buttons
    slideLeft.addEventListener('click', () => {
        slider.scrollLeft -= 300; // Adjust the amount to scroll
    });

    slideRight.addEventListener('click', () => {
        slider.scrollLeft += 300; // Adjust the amount to scroll
    });
});
</script> --}}
@endsection

@push('style')
    <style>
        /* Chaldal Family */
        .policy-icon {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #ddd;
            transition: transform 0.3s ease;
        }

        .icon-wrapper {
            flex-shrink: 0;
            padding: 6px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f0f0f0, #e2e2e2);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .policy-box {
            transition: all 0.3s ease;
        }

        .policy-box:hover {
            background-color: #ffffff;
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
        }

        .policy-box:hover .policy-icon {
            transform: scale(1.1);
        }

        /* End Chaldal Family */
    </style>

    <!-- Bootstrap JS & Font Awesome -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>



    <style>
        /* Categories */
        .custom-category-section {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
            padding: 20px;
        }

        .custom-category-header {
            background-color: #f1f5ff;
            padding: 15px 20px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            color: #2b2b2b;
        }

        .category-scroll-row {
            display: flex;
            overflow-x: auto;
            gap: 16px;
            padding: 15px 0;
            scroll-behavior: smooth;
        }

        .category-scroll-row::-webkit-scrollbar {
            height: 6px;
        }

        .category-scroll-row::-webkit-scrollbar-thumb {
            background: #c0c0c0;
            border-radius: 10px;
        }

        .custom-category-card {
            flex: 0 0 auto;
            width: 100px;
            text-align: center;
            border-radius: 8px;
            background-color: #fafafa;
            padding: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }

        .custom-category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .custom-category-img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .custom-category-name {
            font-size: 13px;
            font-weight: 500;
            color: #333;
        }

        .show-all-btn {
            text-align: right;
            margin-top: 10px;
        }

        .show-all-btn a {
            font-weight: bold;
            font-size: 14px;
            color: #007bff;
            text-decoration: none;
        }

        .show-all-btn a:hover {
            text-decoration: underline;
        }

        /* End Categories */
    </style>
@endpush
