@extends('layouts.shop')

@section('title', 'My orders')

@section('content')
    <h1 class="mb-4">My orders</h1>

    @if($orders->isEmpty())
        <div class="alert alert-info">
            You have no orders yet.
            <a href="{{ route('products.index') }}" class="alert-link">Browse products</a>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Date</th>
                            <th class="text-end">Items</th>
                            <th class="text-end">Total</th>
                            <th>Payment method</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="fw-semibold">#{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                <td class="text-end">{{ $order->items_count }}</td>
                                <td class="text-end">{{ number_format($order->total, 2) }} MAD</td>
                                <td>{{ $order->paymentMethodLabel() }}</td>
                                <td><span class="badge text-bg-{{ $order->paymentStatusColor() }}">{{ ucfirst($order->payment_status) }}</span></td>
                                <td><span class="badge text-bg-{{ $order->statusColor() }}">{{ ucfirst($order->status) }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
