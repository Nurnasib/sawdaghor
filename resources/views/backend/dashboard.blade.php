@extends('backend.layouts.app')

@section('content')
@if(auth()->user()->can('smtp_settings') && env('MAIL_USERNAME') == null && env('MAIL_PASSWORD') == null)
    <div class="">
        <div class="alert alert-danger d-flex align-items-center">
            {{translate('Please Configure SMTP Setting to work all email sending functionality')}},
            <a class="alert-link ml-2" href="{{ route('smtp_settings.index') }}">{{ translate('Configure Now') }}</a>
        </div>
    </div>
@endif
<!--<form action="{{ route('admin.dashboard') }}" method="GET">-->
<!--    <div class=" row gutters-5 mb-2">-->
<!--        <div class="col-md-3">-->
<!--            <div class="form-group mb-0">-->
<!--                <input type="text" class="form-control form-control-sm aiz-date-range" id="search" name="date_range"@isset($date_range) value="{{ $date_range }}" @endisset placeholder="{{ translate('Daterange') }}">-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="col-md-2">-->
<!--            <button class="btn btn-md btn-primary" type="submit">-->
<!--                {{ translate('Filter') }}-->
<!--            </button>-->
<!--        </div>-->
<!--    </div>-->
<!--</form>-->
@if(auth()->user()->user_type == 'admin')
    <div class="row gutters-10">
        <div class="col-lg-12">
            <div class="row gutters-10">
                <div class="col-4">
                    <div class="bg-grad-1 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Monthly') }} {{ translate('Sell') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">{{ single_price($monthly_sell) }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>

                <div class="col-4">
                    <div class="bg-grad-2 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Total') }} {{ translate('Income') }}</span>

                            </div>
                            <div class="h3 fw-700 mb-3">{{ single_price($monthly_income-$monthly_shipping_cost) }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>

                <div class="col-4">
                    <div class="bg-grad-3 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Total') }} {{ translate('Seller Income') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">{{ single_price($seller_income) }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-grad-4 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Due To') }} {{ translate('Affiliate') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">
                                {{single_price($du_to_affiliate)}}
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-grad-5 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Delivery Boy') }} {{ translate('Remaining') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">
                                {{single_price($delivery_boy_remaining)}}
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

    <div class="col-lg-12">
            <div class="row gutters-10">
                <!-- <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0 fs-14">{{ translate('Products') }}</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="pie-1" class="w-100" height="305"></canvas>
                        </div>
                    </div>
                </div> -->
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0 fs-14">{{ translate('Sales statistics') }}</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="pie-2" class="w-100" height="305"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-4">
                    <div class="card" style="font-size: 16px;">
                        <div class="card-header">
                            <h6 class="mb-0 fs-14">{{ translate('Income statistics') }}</h6>
                        </div>
                        <div class="card-body">
                            <table style="width: 100%">
                                <tr><th>Total Sell</th><td>{{single_price($total_sell)}}</td></tr>
                                <tr><th>Total Branch Income</th><td>{{single_price($total_income+$total_shipping_cost)}}</td></tr>
                                <tr><th>Due To Seller</th><td>{{ single_price($seller_income) }}</td></tr>
                                <tr><th>Due to Affiliate</th><td>{{single_price($du_to_affiliate)}}</td></tr>
                                <tr><th>Due to Admin</th><td>{{single_price($du_to_admin)}}</td></tr>
                            </table>
                        </div>
                        <div class="card-footer">
                        <table style="width: 100%">
                            <tr><th>Branch Balance</th><td style="text-align: center">{{single_price($balance)}}</td></tr>
                            </table>

                        </div>
                    </div>
                </div>

                <div class="col-4">
                    <div class="card" style="font-size: 16px;">
                        <div class="card-header">
                            <h6 class="mb-0 fs-14">{{ translate('Total Count') }}</h6>
                        </div>
                        <div class="card-body">
                            <table style="width: 100%">
                                <tr><th>Order</th><td>{{$order_count}}</td></tr>
                                <tr><th>Pending Order</th><td>{{$pending_order_count}}</td></tr>
                                <tr><th>Seller</th><td>{{$seller_count}}</td></tr>
                                <tr><th>Customer</th><td>{{ $customer_count }}</td></tr>
                                <tr><th>Affiliate</th><td>{{$affiliate_count}}</td></tr>
                                <tr><th>Delivery Boy</th><td>{{$delivery_boy_count}}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0 fs-14">{{ translate('Category wise product sale') }}</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="graph-1" class="w-100" height="300"></canvas>
                        </div>
                    </div>
                </div> -->

        </div>
    </div>
@endif
@if(auth()->user()->user_type == 'branch')
    <div class="row gutters-10">
        <div class="col-lg-12">
            <div class="row gutters-10">
                <div class="col-4">
                    <div class="bg-grad-1 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Monthly') }} {{ translate('Sell') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">{{ single_price($monthly_sell) }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-grad-2 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Monthly') }} {{ translate('Income') }}</span>

                            </div>
                            <div class="h3 fw-700 mb-3">{{ (single_price($monthly_income+$monthly_shipping_cost)) }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-grad-3 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Due To') }} {{ translate('Seller') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">{{ single_price($seller_income) }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-grad-4 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Due To') }} {{ translate('Affiliate') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">
                                {{single_price($du_to_affiliate)}}
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-grad-5 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Delivery Boy') }} {{ translate('Remaining') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">
                                {{single_price($delivery_boy_remaining)}}
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

    <div class="col-lg-12">
            <div class="row gutters-10">
                <div class="col-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0 fs-14">{{ translate('Sales statistics') }}</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="pie-2" class="w-100" height="305"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-4">
                    <div class="card" style="font-size: 16px;">
                        <div class="card-header">
                            <h6 class="mb-0 fs-14">{{ translate('Income statistics') }}</h6>
                        </div>
                        <div class="card-body">
                            <table style="width: 100%">
                                <tr><th>Total Sell</th><td>{{single_price($total_sell)}}</td></tr>
                                <tr><th>Total Income</th><td>{{single_price($total_income+$total_shipping_cost)}}</td></tr>
                                <tr><th>Due To Seller</th><td>{{ single_price($seller_income) }}</td></tr>
                                <tr><th>Due to Affiliate</th><td>{{single_price($du_to_affiliate)}}</td></tr>
                                <tr><th>Due to Admin</th><td>{{single_price($du_to_admin)}}</td></tr>
                            </table>
                        </div>
                        <div class="card-footer">
                            <table style="width: 100%">
                                <tr><th>Payble</th><td style="text-align: right">{{single_price($payble)}}</td></tr>
                            </table>
                        </div>
                        <div class="card-footer">
                            <table style="width: 100%">
                                <tr><th>Paid</th><td style="text-align: right">{{single_price($total_paid)}}</td></tr>
                            </table>
                        </div>
                        <div class="card-footer">
                            <table style="width: 100%">
                                <tr><th>Balance</th><td style="text-align: right">{{single_price($balance)}}</td></tr>
                            </table>
                        </div>
                        <div class="card-footer">
                            <table style="width: 100%">
                                <tr><th>Total Cash</th><td style="text-align: right">{{single_price(($balance+$payble)-$total_paid)}}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-4">
                    <div class="card" style="font-size: 16px;">
                        <div class="card-header">
                            <h6 class="mb-0 fs-14">{{ translate('Total Count') }}</h6>
                        </div>
                        <div class="card-body">
                            <table style="width: 100%">
                                <tr><th>Order</th><td>{{$order_count}}</td></tr>
                                <tr><th>Pending Order</th><td>{{$pending_order_count}}</td></tr>
                                <tr><th>Seller</th><td>{{$seller_count}}</td></tr>
                                <tr><th>Customer</th><td>{{ $customer_count }}</td></tr>
                                <tr><th>Affiliate</th><td>{{$affiliate_count}}</td></tr>
                                <tr><th>Delivery Boy</th><td>{{$delivery_boy_count}}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0 fs-14">{{ translate('Category wise product sale') }}</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="graph-1" class="w-100" height="300"></canvas>
                        </div>
                    </div>
                </div> -->

        </div>
    </div>
@endif


@endsection
@section('script')
<script type="text/javascript">
    // AIZ.plugins.chart('#pie-1',{
    //     type: 'doughnut',
    //     data: {
    //         labels: [
    //             '{{translate('Total published products')}}',
    //             '{{translate('Total sellers products')}}',
    //             '{{translate('Total admin products')}}'
    //         ],
    //         datasets: [
    //             {
    //                 data: [
    //                     {{ \App\Models\Product::where('published', 1)->count() }},
    //                     {{ \App\Models\Product::where('published', 1)->where('added_by', 'seller')->count() }},
    //                     {{ \App\Models\Product::where('published', 1)->where('added_by', 'admin')->count() }}
    //                 ],
    //                 backgroundColor: [
    //                     "#fd3995",
    //                     "#34bfa3",
    //                     "#5d78ff",
    //                     '#fdcb6e',
    //                     '#d35400',
    //                     '#8e44ad',
    //                     '#006442',
    //                     '#4D8FAC',
    //                     '#CA6924',
    //                     '#C91F37'
    //                 ]
    //             }
    //         ]
    //     },
    //     options: {
    //         cutoutPercentage: 70,
    //         legend: {
    //             labels: {
    //                 fontFamily: 'Poppins',
    //                 boxWidth: 10,
    //                 usePointStyle: true
    //             },
    //             onClick: function () {
    //                 return '';
    //             },
    //             position: 'bottom'
    //         }
    //     }
    // });

    AIZ.plugins.chart('#pie-2',{
        type: 'doughnut',
        data: {
            labels: [
                '{{translate('Total Sell')}}',
                '{{translate('Total Income')}}',
                '{{translate('Balance')}}'
            ],
            datasets: [
                {
                    data: [
                        {{ $total_sell }},
                        {{$total_income+$total_shipping_cost}},
                        {{ $balance}}
                    ],
                    backgroundColor: [
                        "#fd3995",
                        "#34bfa3",
                        "#5d78ff",
                        '#fdcb6e',
                        '#d35400',
                        '#8e44ad',
                        '#006442',
                        '#4D8FAC',
                        '#CA6924',
                        '#C91F37'
                    ]
                }
            ]
        },
        options: {
            cutoutPercentage: 70,
            legend: {
                labels: {
                    fontFamily: 'Montserrat',
                    boxWidth: 10,
                    usePointStyle: true
                },
                onClick: function () {
                    return '';
                },
                position: 'bottom'
            }
        }
    });
</script>
@endsection
