@php
    $shopCategories = \App\Models\ShopCategory::all();
@endphp
@if ($shopCategories->count() > 0)
    <section class="mb-4">
        <div class="container">
            <div class="px-2 py-5 px-md-4 py-md-3 bg-white shadow-sm rounded w-100">
                <div class="d-flex mb-3 align-items-baseline border-bottom">
                    <h3 class="h5 fw-700 mb-0">
                        <span class="border-bottom border-primary border-width-2 pb-3 d-inline-block">{{ translate('Shop Categories') }}</span>
                    </h3>
                    {{-- <a href="{{ route('shop_categories.all') }}" class="ml-auto mr-0 btn btn-primary btn-sm shadow-md text-white">
                        {{ translate('View All') }}
                    </a> --}}
                </div>
                <div class="aiz-carousel gutters-10 half-outside-arrow" data-items="8" data-xl-items="8" data-lg-items="4" data-md-items="3" data-sm-items="2" data-xs-items="2" data-arrows='true' data-infinite='true'>
                    @foreach ($shopCategories as $key => $category)
                        <div class="carousel-box">
                            <a href="{{ route('shop_categories.show', $category->id) }}" class="text-reset d-block">
                                <div class="text-center">
                                    <img class="lazyload mx-auto" style="height: 120px;width:130px"
                                        src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                        data-src="{{ uploaded_asset($category->image ?? '') }}"
                                        alt="{{ $category->name }}"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                    <span class="fw-600 fs-14 mt-2 d-block">{{ $category->name }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif