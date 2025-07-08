@extends('frontend.layouts.app')

@section('content')
<section class="gry-bg py-5">
    <div class="profile">
        <div class="container">
            <div class="row">
                <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8 mx-auto">
                    <div class="card">
                        <div class="text-center pt-4">
                            <h1 class="h4 fw-600">
                                Customer Login
                            </h1>
                        </div>

                        <div class="px-4 py-3 py-lg-4">
                            <form method="POST" action="{{ route('customer.request.otp') }}">
                                @csrf
                                
                                <div class="form-group">
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="name"
                                        placeholder="Your Name"
                                        value="{{ old('name') }}"
                                        required
                                    >
                                    @error('name')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input
                                        type="tel"
                                        class="form-control"
                                        name="phone"
                                        placeholder="Phone Number"
                                        value="{{ old('phone') }}"
                                        required
                                    >
                                    @error('phone')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-5">
                                    <button type="submit" class="btn btn-primary btn-block fw-600">
                                        Login
                                    </button>
                                </div>
                            </form>

                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</section>
@endsection
