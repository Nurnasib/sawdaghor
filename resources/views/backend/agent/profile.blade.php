@extends(auth()->user()->user_type == 'agent' ? 'backend.agent.layouts.app' : 'backend.layouts.app')

@section('content')

<style>
    #watermark {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url('https://nityapanyabd.com/public/uploads/all/cPFbxTCUKO5izEutTwPSBConMvuUSKyDzNHaC9rY.png');
        background-size: 50%;
        background-repeat: no-repeat;
        background-position: center;
        opacity: 0.1;
        z-index: -1;
        pointer-events: none;
    }

    @media print {
        #watermark {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 60%;
            background-size: 50%;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.1;
            z-index: -1;
        }

        #printableArea * {
            z-index: 1;
        }

        .signature {
            margin-top: 30rem;
        }

        .btn {
            display: none;
        }

        .no-print{
                display: none !important;
            }
    }
</style>

<div class="row">
    <div class="col-xl-12 col-lg-12">
        <div class="card">
            <div class="card-header text-center">
                <button class="btn btn-dark" onclick="printDiv()">
                    <span class="">Print</span>
                </button>
            </div>
            <div class="card-body" id="printableArea">
                <div id="logoArea" class="container">
                    <img src="https://nityapanyabd.com/public/uploads/all/cPFbxTCUKO5izEutTwPSBConMvuUSKyDzNHaC9rY.png" alt="Logo" style="width: 150px; margin-bottom: 20px;">
                </div>

                <!-- Watermark for the first page -->
                <div id="watermark"></div>

                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="col-md-12 text-center">
                            @if(!empty($data['agentData']['personal_image']))
                            <img src="{{ asset('public/'.$data['agentData']['personal_image']) ?? '' }}" alt="Personal Image" style="height: 255px;width: 258px;">
                            @else
                            ""
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Personal and Company Information -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card-header">
                            <h4 class="card-title">Personal Information</h4>
                        </div>
                        <ul>
                            <li class=""> <span class="font-weight-bold">  Owner Name: </span> {{$data->name}}</li>
                            <li class=""> <span class="font-weight-bold">  Owner phone: </span> {{$data->phone}}</li>
                            <li class=""> <span class="font-weight-bold">  Date of Birth: </span> {{$data->Date_of_birth ?? ''}}</li>
                            <li class=""> <span class="font-weight-bold">  Email: </span>{{$data->email ?? ''}}</li>
                            <li class=""> <span class="font-weight-bold">  District: </span>{{$data->district->name ?? ''}}</li>
                            <li class=""> <span class="font-weight-bold">  Zila: </span>{{$data->zila->name ?? ''}}</li>
                            <li class=""> <span class="font-weight-bold">  Thana: </span>{{$data->thana->name ?? ''}}</li>
                            <li class=""> <span class="font-weight-bold">  Distributors: </span>{{$data->distributor->name ?? ''}}</li>
                            <li class=""> <span class="font-weight-bold">  Referance: </span>{{$data->referance->name ?? ''}}</li>
                        </ul>
                    </div>

                    <div class="col-md-6">
                        <div class="card-header">
                            <h4 class="card-title">Company Information</h4>
                        </div>
                        <ul>
                            <li class=""><span class="font-weight-bold"> Company Name: </span> {{$data->company_name ?? ''}}</li>
                            <li class=""><span class="font-weight-bold"> Company Address: </span>{{$data->company_address ?? ''}}</li>
                            <li class=""><span class="font-weight-bold"> Company Phone: </span> {{$data->compnay_phone ?? ''}}</li>
                            <li class=""><span class="font-weight-bold"> Buisness Type: </span> {{$data->business_type ?? ''}}</li>

                        </ul>
                    </div>
                </div>

                <!-- Signature Section -->
                <div class="signature">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-6">
                                Customer Signature<br>
                                ................................
                            </div>
                            <div class="col-6 text-right">
                                Authorize Signature<br>
                                .................................
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Page break after signature section -->
                <div class="page-break"></div>
                <!-- Documents Section -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card-header">
                            <h4 class="card-title">Documents</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <div class="col-md-12">
                                    <div class="font-weight-bold">Company Owner Image: </div>
                                    @if(!empty($data->company_owner_image))
                                    <img src="{{ asset('public/'.$data->company_owner_image)  ?? ''}}" alt="RL Image" width="60%" height="100%">
                                    @else
                                    ""
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <div class="font-weight-bold">Company Banner Image:</div>
                                @if(!empty($data->company_banner_image))
                                <img src="{{ asset('public/'.$data->company_banner_image)  ?? ''}}" alt="RL Image" width="100%">
                                @else
                                ""
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <div class="font-weight-bold">Nid Fornt:</div>
                                @if(!empty($data->nid_image))
                                <img src="{{ asset('public/'.$data->nid_image)  ?? ''}}" alt="RL Image" width="60%">
                                @else
                                ""
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <div class="font-weight-bold">Trade license:</div>
                                @if(!empty($data->Trade_license))
                                <img src="{{ asset('public/'.$data->Trade_license)  ?? ''}}" alt="RL Image" width="60%">
                                @else
                                ""
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <div class="font-weight-bold">Tin Certificate:</div>
                                @if(!empty($data->Tin_certificate))
                                <img src="{{ asset('public/'.$data->Tin_certificate) ?? ''}}" alt="RL Image" width="100%">
                                @else
                                ""
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <div class="font-weight-bold">TIN Image:</div>
                                @if(!empty($data['agentData']['tin_image']))
                                <img src="{{ asset('public/'.$data['agentData']['tin_image'])  ?? ''}}" alt="RL Image" width="100%">
                                @else
                                ""
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    .page-break {
                        page-break-after: always;
                    }

                    .col-md-4 {
                        padding-top: 40px;
                    }
                </style>

            </div>
        </div>
    </div>

    <script>
        function printDiv() {
            window.print();
        }
    </script>

@endsection

@section('script')
@endsection
