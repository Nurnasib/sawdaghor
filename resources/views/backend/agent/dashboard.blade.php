@extends('backend.agent.layouts.app')

@section('content')

<div class="row">
    @for ($i = 0; $i < 3; $i++)
    <div class="col-md-4 p-4">
        <div class="card shadow-lg border-0 mb-4">
            <div class="card-body text-center">
                <div class="order-icon mb-3">
                    <i class="las la-shopping-bag fa-3x text-primary"></i>
                </div>
                <h5 class="card-title">Total Order #{{ $i + 1 }}</h5>
                <p class="card-text"><strong>Customer:</strong> John Doe</p>
                <p class="card-text"><strong>Date:</strong> {{ \Carbon\Carbon::now()->format('M d, Y') }}</p>
                <p class="card-text"><strong>Total:</strong> ${{ number_format(199.99, 2) }}</p>
                <p class="card-text"><strong>Status:</strong> <span class="badge badge-success">Approved</span></p>

            </div>
        </div>
    </div>
    @endfor
</div>

@endsection

@section('script')
@endsection
