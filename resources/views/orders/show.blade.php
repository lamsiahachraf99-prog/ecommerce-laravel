@extends('layouts.shop')

@section('title', 'Order #'.$order->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Order #{{ $order->id }}</h1>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">Back to my orders</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Quantity</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product?->name ?? 'Deleted product' }}</td>
                                    <td class="text-end">{{ number_format($item->price, 2) }} MAD</td>
                                    <td class="text-end">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->price * $item->quantity, 2) }} MAD</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end">{{ number_format($order->total, 2) }} MAD</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">Details</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Placed on</span>
                        <span>{{ $order->created_at->format('Y-m-d H:i') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Order status</span>
                        <span class="badge text-bg-{{ $order->statusColor() }}">{{ ucfirst($order->status) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Payment method</span>
                        <span>{{ $order->paymentMethodLabel() }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Payment status</span>
                        <span class="badge text-bg-{{ $order->paymentStatusColor() }}">{{ ucfirst($order->payment_status) }}</span>
                    </li>
                    @if($order->paid_at)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Paid on</span>
                            <span>{{ $order->paid_at->format('Y-m-d H:i') }}</span>
                        </li>
                    @endif
                    @if($order->payment_reference)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Reference</span>
                            <code>{{ $order->payment_reference }}</code>
                        </li>
                    @endif
                </ul>
            </div>

            @if($order->payment_method === 'cod' && $order->payment_status === 'unpaid' && $order->status !== 'cancelled')
                <div class="alert alert-warning mt-3 mb-0">Please pay the delivery person in cash when your order arrives.</div>
            @endif
        </div>
    </div>
@endsection
