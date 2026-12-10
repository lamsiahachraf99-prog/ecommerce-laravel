@extends('layouts.shop')

@section('title', 'PayPal (simulated)')

@section('content')
    <div class="mx-auto" style="max-width: 460px;">
        <div class="card shadow-sm">
            <div class="card-body text-center p-4">
                <div class="badge text-bg-warning mb-3">Demo page, not the real PayPal</div>
                <h1 class="h4 mb-3">PayPal approval</h1>
                <p class="mb-1">L.Achraf SHOP requests a payment of</p>
                <p class="fs-3 fw-bold mb-4">{{ number_format($amount, 2) }} MAD</p>

                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('simulated.paypal.cancel', $token) }}" class="flex-fill">
                        @csrf
                        <button class="btn btn-outline-secondary w-100">Cancel</button>
                    </form>
                    <form method="POST" action="{{ route('simulated.paypal.approve', $token) }}" class="flex-fill">
                        @csrf
                        <button class="btn btn-primary w-100">Approve</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
