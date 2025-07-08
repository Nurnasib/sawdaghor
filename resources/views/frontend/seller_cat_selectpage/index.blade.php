@extends('frontend.layouts.app')

@section('content')

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />


<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>



<div class="container py-5">
    <h3 class="text-center mb-5 font-weight-bold">Select Your Shop Category</h3>

    <div class="row">
        <div class="col-md-10 mx-auto">
            <form method="POST" action="">
        @csrf


        <div class="row justify-content-center">

            @php  
            $sellerCategories = App\Models\SellerCategory::all();
            @endphp 

            {{-- @foreach($sellerCategories as $category)
                <div class="col-md-3 col-sm-6 mb-4">
                    <label class="category-box text-center">
                        <input type="radio" name="category" value="{{ $category->id }}">
                        <div class="category-label">
                            {{ strtoupper($category->name) }}
                        </div>
                    </label>
                </div>
            @endforeach --}}

                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        @foreach($sellerCategories as $category)
                            <div class="swiper-slide">
                                <label class="category-box text-center d-block">
                                    <input type="radio" name="category" value="{{ $category->id }}">
                                    <div class="category-label">
                                        {{ strtoupper($category->name) }}
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <!-- Swiper navigation -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>



        </div>

        
    </form>
        </div>
    </div>

    {{-- Seller Delivery Options  --}}

  <div class="row mt-5">
    <h3 class="text-center mb-5 font-weight-bold w-100">Select Your Delivery Option</h3>
    
    <div class="col-md-12 mx-auto">
        <form action="" method="POST">
            @csrf

            <div class="row justify-content-center">
                <!-- Own Delivery Method -->
                <div class="col-md-3 mb-3">
                    <input type="radio" name="shipping_method" id="custom_delivery" value="custom" class="d-none" required>
                    <label for="custom_delivery" class="custom-box-option">
                        Own Delivery Method
                    </label>
                </div>

                <!-- Admin Provided Default Shipping -->
                <div class="col-md-3 mb-3">
                    <input type="radio" name="shipping_method" id="default_delivery" value="default" class="d-none">
                    <label for="default_delivery" class="custom-box-option">
                        Admin Delivery Method
                    </label>
                </div>
            </div>

            
        </form>
    </div>
</div>




<div class="row mt-5">
    <h4 class="text-center mb-4 font-weight-bold w-100">Select Delivery Days (Which days will you deliver?)</h4>

    <form action="" method="POST" class="col-md-12">
        @csrf

        <div class="row justify-content-center">
            @php
                $weekDays = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
            @endphp

            @foreach($weekDays as $day)
                <div class="col-md-2 col-4 mb-3">
                    <input type="checkbox" name="delivery_days[]" id="day_{{ strtolower($day) }}" value="{{ $day }}" class="d-none">
                    <label for="day_{{ strtolower($day) }}" class="custom-box-option">
                        {{ $day }}
                    </label>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-3">
            <button type="submit" class="btn btn-danger">Submit</button>
        </div>
    </form>
</div>



        



</div>

<style>

     .custom-box-option {
        display: block;
        padding: 20px;
        text-align: center;
        background-color: #fff;
        border: 2px solid #dee2e6;
        border-radius: 12px;
        font-weight: 600;
        color: #333;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .custom-box-option:hover {
        border-color: green;
        color: #e83e8c;
    }

    input[type="checkbox"]:checked + .custom-box-option {
        background-color: green;
        color: #fff;
        border-color: #e83e8c;
    }


  .custom-box-option {
        display: block;
        padding: 20px;
        text-align: center;
        background-color: #fff;
        border: 2px solid #dee2e6;
        border-radius: 12px;
        font-weight: 600;
        color: #333;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .custom-box-option:hover {
        border-color: #e83e8c;
        color: #e83e8c;
    }

    input[type="radio"]:checked + .custom-box-option {
        background-color: #e83e8c;
        color: #fff;
        border-color: #e83e8c;
    }





.swiper-slide {
    width: auto;
    text-align: center;
    padding: 10px;
}

    /* body {
        background-color: #f5f7fb;
    } */

    .category-box {
        display: block;
        position: relative;
        padding: 30px 10px;
        background: white;
        border: 2px solid transparent;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        font-weight: bold;
        font-size: 20px;
        color: #333;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .category-box:hover {
        background-color: #f0f4ff;
        border-color: #007bff;
    }

    .category-box input[type="radio"] {
        display: none;
    }

    .category-box input[type="radio"]:checked + .category-label {
        color: #007bff;
    }

    .category-box input[type="radio"]:checked {
        border-color: #007bff;
        background-color: #e9f3ff;
    }

    .category-box input[type="radio"]:checked + .category-label::after {
        content: '✔';
        position: absolute;
        top: -10px;
        right: -15px;
        background: #007bff;
        color: white;
        font-size: 14px;
        padding: 4px 7px;
        border-radius: 50%;
    }

    .category-label {
        transition: 0.3s ease;
    }
</style>


<script>
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 4,
        spaceBetween: 20,
        grid: {
            rows: 2,
            fill: 'row'
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            768: {
                slidesPerView: 2
            },
            992: {
                slidesPerView: 3
            },
            1200: {
                slidesPerView: 4
            }
        }
    });
</script>

@endsection