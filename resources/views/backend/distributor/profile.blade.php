@extends((auth()->check() && auth()->user()->user_type == 'Distributor') || auth('employee')->check() ? 'backend.Distributor.layouts.app' : 'backend.layouts.app')

@section('content')
    <style>
        #watermark {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            /* background-image: url('https://nityapanyabd.com/public/uploads/all/cPFbxTCUKO5izEutTwPSBConMvuUSKyDzNHaC9rY.png'); */
            background-size: 50%;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.05;
            /* Lighter watermark for subtle branding */
            z-index: -1;
            pointer-events: none;
        }

        @media print {
            #watermark {
                position: fixed;
                top: 30%;
                left: 0;
                right: 0;
                bottom: 20%;
                background-size: 80%;
                background-repeat: no-repeat;
                background-position: center;
                opacity: 0.05;
                z-index: -1;
            }

            #printableArea * {
                z-index: 1;
            }

            .signature {
                margin-top: 20rem;
                /* Adjusted margin for better spacing */
            }

            .btn,
            .no-print {
                display: none !important;
            }

            ul {

                font-size: 16px;
            }
        }

        /* General styling */
        .card-header h4 {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-weight: bold;
        }

        ul {
            list-style: none;
            padding-left: 0;
            font-size: 16px;
        }

        ul li {
            padding: 0.5rem 0;
        }

        .font-weight-bold {
            color: #343a40;
            font-weight: 600;
        }

        .signature div {
            font-family: 'Courier New', Courier, monospace;
            font-size: 16px;
        }

        .page-break {
            page-break-after: always;
        }

        .no-print {
            display: block;
        }

        /* Enhanced button */
        .btn-print {
            font-size: 16px;
            padding: 10px 20px;
            margin-bottom: 20px;
            background-color: #343a40;
            color: white;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .btn-print:hover {
            background-color: #495057;
        }
    </style>

    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card">
                <div class="card-header text-center">
                    <button class="btn-print" onclick="printDiv()">
                        <span>Print</span>
                    </button>
                </div>
                <div class="card-body" id="printableArea">
                    <!-- Company Logo -->
                    <div class="text-center mb-4">
                        <img src=""
                            alt="Company Logo" style="width: 150px;">
                    </div>

                    <!-- Watermark for the first page -->

                    <!-- Personal and Company Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4 class="card-title">Personal Information</h4>
                            <ul>
                                <li><span class="font-weight-bold">Owner Name: </span> {{ $data->name }}</li>
                                <li><span class="font-weight-bold">Owner Phone: </span> {{ $data->phone }}</li>
                                <li><span class="font-weight-bold">Date of Birth: </span> {{ $data->Date_of_birth ?? '' }}
                                </li>
                                <li><span class="font-weight-bold">Email: </span> {{ $data->email ?? '' }}</li>
                                <li><span class="font-weight-bold">District: </span> {{ $data->district->name ?? '' }}</li>
                                <li><span class="font-weight-bold">Zila: </span> {{ $data->zila->name ?? '' }}</li>
                                <li><span class="font-weight-bold">Thana: </span> {{ $data->thana->name ?? '' }}</li>
                            </ul>
                        </div>
                        <div id="watermark"></div>

                        <div class="col-md-6">
                            <h4 class="card-title">Company Information</h4>
                            <ul>
                                <li><span class="font-weight-bold">Distributor Id: </span> {{ $data->unique_id ?? '' }}</li>
                                <li><span class="font-weight-bold">Company Name: </span> {{ $data->company_name ?? '' }}
                                </li>
                                <li><span class="font-weight-bold">Company Address: </span>
                                    {{ $data->company_address ?? '' }}</li>
                                <li><span class="font-weight-bold">Company Phone: </span> {{ $data->compnay_phone ?? '' }}
                                </li>
                                <li><span class="font-weight-bold">Business Type: </span> {{ $data->business_type ?? '' }}
                                </li>
                                <li><span class="font-weight-bold">Distributor Type: </span>
                                    {{ $data->distributor_type == 'Distributor' ? 'General Distributor' : 'Super Distributor' ?? '' }}
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Signature Section -->
                    <div class="signature row mb-4">
                        <div class="col-6">
                            Customer Signature<br> ................................
                        </div>
                        <div class="col-6 text-right">
                            Authorize Signature<br> ............................
                        </div>
                    </div>

                    <!-- Documents Section -->
                    <div class="row">
                        <div class="col-md-12">
                            <h4 class="card-title">Documents</h4>
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <div class="font-weight-bold">Company Owner Image:</div>
                                    @if (!empty($data->company_owner_image))
                                        <img src="{{ asset('public/' . $data->company_owner_image) ?? '' }}"
                                            alt="Owner Image" style="width: 60%; height: auto;">
                                    @else
                                        <p>No image available</p>
                                    @endif
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <div class="font-weight-bold">Company Banner Image:</div>
                                    @if (!empty($data->company_banner_image))
                                        <img src="{{ asset('public/' . $data->company_banner_image) ?? '' }}"
                                            alt="Banner Image" style="width: 100%; height: auto;">
                                    @else
                                        <p>No banner available</p>
                                    @endif
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <div class="font-weight-bold">NID Front:</div>
                                    @if (!empty($data->nid_image))
                                        <img src="{{ asset('public/' . $data->nid_image) ?? '' }}" alt="NID Image"
                                            style="width: 60%;">
                                    @else
                                        <p>No NID available</p>
                                    @endif
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <div class="font-weight-bold">Trade License:</div>
                                    @if (!empty($data->Trade_license))
                                        <img src="{{ asset('public/' . $data->Trade_license) ?? '' }}" alt="Trade License"
                                            style="width: 60%;">
                                    @else
                                        <p>No Trade License available</p>
                                    @endif
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <div class="font-weight-bold">TIN Certificate:</div>
                                    @if (!empty($data->Tin_certificate))
                                        <img src="{{ asset('public/' . $data->Tin_certificate) ?? '' }}"
                                            alt="TIN Certificate" style="width: 100%;">
                                    @else
                                        <p>No TIN available</p>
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
