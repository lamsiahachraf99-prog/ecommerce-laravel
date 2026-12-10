@extends('layouts.shop')

@section('title', 'Admin dashboard')

@section('content')
    <h1 class="mb-4">Admin dashboard</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Revenue (paid orders)</div>
                    <div class="fs-3 fw-bold text-success">{{ number_format($revenue, 2) }} MAD</div>
                    <div class="form-text">Paid and not cancelled.</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Cash on delivery to collect</div>
                    <div class="fs-3 fw-bold text-warning">{{ number_format($codToCollect, 2) }} MAD</div>
                    <div class="form-text">Counted as revenue once the order is marked as delivered.</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Orders</div>
                    <div class="fs-3 fw-bold">{{ $orders->count() }}</div>
                    <div class="form-text">{{ $orders->where('payment_status', 'paid')->count() }} paid.</div>
                </div>
            </div>
        </div>
    </div>

    <h2 class="h4 mb-3">All orders</h2>

    @if($orders->isEmpty())
        <div class="alert alert-info">There are no orders yet.</div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th class="text-end">Total</th>
                            <th>Payment method</th>
                            <th>Payment</th>
                            <th style="width:260px">Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="fw-semibold">#{{ $order->id }}</td>
                                <td>{{ $order->user?->name ?? 'Deleted user' }}</td>
                                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                <td class="text-end">{{ number_format($order->total, 2) }} MAD</td>
                                <td>{{ $order->paymentMethodLabel() }}</td>
                                <td><span class="badge text-bg-{{ $order->paymentStatusColor() }}">{{ ucfirst($order->payment_status) }}</span></td>
                                <td>
                                    @if($order->status === 'cancelled')
                                        <span class="badge text-bg-secondary">Cancelled</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="d-flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="form-select form-select-sm" aria-label="Status of order {{ $order->id }}">
                                                @foreach(\App\Models\Order::STATUSES as $status)
                                                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                                @endforeach
                                            </select>
                                            <button class="btn btn-outline-primary btn-sm">Update</button>
                                        </form>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary btn-sm">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
