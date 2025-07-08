@extends('backend.Distributor.layouts.app')

@section('content')
    <style>
        /* Background and text colors for each status card */
        .pending-card {
            background-color: #000000;
            /* Light red */
            color: #ffffff;
            padding: 20px
                /* Dark red */
        }

        .processing-card {
            background-color: #000000;
            /* Light yellow */
            color: #ffffff;
            padding: 20px
                /* Dark red */
                /* Dark yellow */
        }

        .confirmed-card {
            background-color: #000000;
            /* Light green */
            color: #ffffff;
            padding: 20px
                /* Dark red */
                /* Dark green */
        }

        .rejected-card {
            background-color: #000000;
            /* Light pink */
            color: #fdfdfd;
            padding: 20px
                /* Dark red */
                /* Dark red */
        }

        /* Ensure text color for card title and text are consistent */
        .card-title,
        .card-text,
        .order-count {
            color: inherit;
            font-size: 15px
        }
    </style>
    <div class="container mt-5">
        <div class="row mb-4">
            <!-- Pending Orders Card -->
            <div class="col-md-3 p-4">
                <a href="{{ route('Distributor.status', 'pending') }}" class="text-decoration-none">
                    <div class="card shadow-lg border-0 mb-4 status-card pending-card">
                        <div class="card-body text-center">
                            <h5 class="card-title font-weight-bold">
                                Pending
                            </h5>
                            <p class="card-text mb-2">
                                <span class="order-count">
                                    @php
                                        // Check authentication guard and get distributor ID
                                        $distributorId = auth()->check() ? auth()->user()->id : (auth('employee')->check() ? auth('employee')->user()->distributor_id : null);
                                    @endphp
                                    {{ App\Models\DistributorOrder::where('distributor_id', $distributorId)->where('status', 'pending')->count() }} Orders
                                </span>
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Processing Orders Card -->
            <div class="col-md-3 p-4">
                <a href="{{ route('Distributor.status', 'processing') }}" class="text-decoration-none">
                    <div class="card shadow-lg border-0 mb-4 status-card processing-card">
                        <div class="card-body text-center">
                            <h5 class="card-title font-weight-bold">
                                Processing
                            </h5>
                            <p class="card-text mb-2">
                                <span class="order-count">
                                    @php
                                        // Check authentication guard and get distributor ID
                                        $distributorId = auth()->check() ? auth()->user()->id : (auth('employee')->check() ? auth('employee')->user()->distributor_id : null);
                                    @endphp
                                    {{ App\Models\DistributorOrder::where('distributor_id', $distributorId)->where('status', 'processing')->count() }} Orders
                                </span>
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Confirmed Orders Card -->
            <div class="col-md-3 p-4">
                <a href="{{ route('Distributor.status', 'confirmed') }}" class="text-decoration-none">
                    <div class="card shadow-lg border-0 mb-4 status-card confirmed-card">
                        <div class="card-body text-center">
                            <h5 class="card-title font-weight-bold">
                                Confirmed
                            </h5>
                            <p class="card-text mb-2">
                                <span class="order-count">
                                    @php
                                        // Check authentication guard and get distributor ID
                                        $distributorId = auth()->check() ? auth()->user()->id : (auth('employee')->check() ? auth('employee')->user()->distributor_id : null);
                                    @endphp
                                    {{ App\Models\DistributorOrder::where('distributor_id', $distributorId)->where('status', 'confirmed')->count() }} Orders
                                </span>
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Rejected Orders Card -->
            <div class="col-md-3 p-4">
                <a href="{{ route('Distributor.status', 'rejected') }}" class="text-decoration-none">
                    <div class="card shadow-lg border-0 mb-4 status-card rejected-card">
                        <div class="card-body text-center">
                            <h5 class="card-title font-weight-bold">
                                Rejected
                            </h5>
                            <p class="card-text mb-2">
                                <span class="order-count">
                                    @php
                                        // Check authentication guard and get distributor ID
                                        $distributorId = auth()->check() ? auth()->user()->id : (auth('employee')->check() ? auth('employee')->user()->distributor_id : null);
                                    @endphp
                                    {{ App\Models\DistributorOrder::where('distributor_id', $distributorId)->where('status', 'rejected')->count() }} Orders
                                </span>
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Agent Count Card -->
            <div class="col-md-3 p-4">
                <a href="{{ route('Distributor.agents') }}" class="text-decoration-none">
                    <div class="card shadow-lg border-0 mb-4 status-card rejected-card">
                        <div class="card-body text-center">
                            @php
                                // Check authentication guard and get distributor ID
                                $distributorId = auth()->check() ? auth()->user()->id : (auth('employee')->check() ? auth('employee')->user()->distributor_id : null);
                                $distributor = App\Models\User::find($distributorId);
                            @endphp
                            <p class="card-text mb-2">
                                <span class="order-count">
                                    <div class="font-weight-bold mb-2">Agent Count:</div>
                                  @if($distributor->agents){
                                    <div>
                                        {{ $distributor->agents->count()  }}
                                    </div>
                                  }
                                  @endif
                                </span>
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Commission Card -->
            <div class="col-md-3 p-4">
                <a href="#" class="text-decoration-none">
                    <div class="card shadow-lg border-0 mb-4 status-card rejected-card">
                        <div class="card-body text-center">
                            <p class="card-text mb-2">
                                <span class="order-count">
                                    <div class="font-weight-bold mb-2">Commission:</div>
                                    @php
                                        // Check authentication guard and get distributor ID
                                        $distributorId = auth()->check() ? auth()->user()->id : (auth('employee')->check() ? auth('employee')->user()->distributor_id : null);
                                    @endphp
                                    {{-- <div>
                                        {{ distriCommission($distributorId) }}
                                    </div> --}}
                                </span>
                            </p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    </div>
@endsection

@section('script')
    <script>
        // Add hover effect to cards
        document.querySelectorAll('.status-card').forEach(function(card) {
            card.addEventListener('mouseenter', function() {
                card.style.transform = 'translateY(-10px)';
                card.style.boxShadow = '0 15px 30px rgba(0, 0, 0, 0.2)';
            });
            card.addEventListener('mouseleave', function() {
                card.style.transform = 'translateY(0)';
                card.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
            });
        });
    </script>
@endsection
