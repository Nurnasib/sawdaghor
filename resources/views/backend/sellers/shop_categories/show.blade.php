@extends('backend.layouts.app')

@section('content')



@php
    $shops = App\Models\Shop::all();
@endphp

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{ translate('Shop Group Information') }}</h5>
            </div>
            <div class="card-body">
                @foreach($shops as $shop)
                    <div class="shop-info mb-3">
                        <h2>{{ $shop->name }}</h2>
                        <h5>{{$shop->address}}</h5>
                        <img src="{{ $shop->logo ? uploaded_asset($shop->logo) : static_asset('assets/img/placeholder.jpg') }}" alt="{{ $shop->name }}" width="100%" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection
