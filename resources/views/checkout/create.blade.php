@extends('layouts.shop')

@section('title', 'Checkout')

@section('content')
    <style>
        .payment-option { cursor: pointer; border: 2px solid transparent; transition: border-color .15s, box-shadow .15s; }
        .payment-option:hover { border-color: #adb5bd; }
        .btn-check:checked + .payment-option { border-color: #198754; box-shadow: 0 0 0 .2rem rgba(25, 135, 84, .2); }
        .btn-check:focus-visible + .payment-option { outline: 2px solid #0d6efd; outline-offset: 2px; }
    </style>

    <h1 class="mb-4">Checkout</h1>

    @php
        $selected = old('payment_method', array_key_first($methods));
        $icons = ['card' => '💳', 'paypal' => '🅿️', 'cod' => '💵'];
    @endphp

    <div class="row g-4">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form" autocomplete="off">
                @csrf

                <h2 class="h5 mb-3">Payment method</h2>

                <div class="row g-3 mb-4">
                    @foreach($methods as $key => $label)
                        <div class="col-sm-4">
                            <input type="radio" class="btn-check" name="payment_method" id="pm-{{ $key }}"
                                   value="{{ $key }}" autocomplete="off" @checked($selected === $key)>
                            <label class="card payment-option h-100 p-3 text-center shadow-sm" for="pm-{{ $key }}">
                                <span class="fs-2" aria-hidden="true">{{ $icons[$key] ?? '' }}</span>
                                <span class="fw-semibold">{{ $label }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>

                {{-- Card --}}
                @if(isset($methods['card']))
                    <div class="card shadow-sm mb-4 payment-panel" id="panel-card">
                        <div class="card-body">
                            @if($collectsCard)
                                <h3 class="h6 mb-3">Card details</h3>

                                <div class="mb-3">
                                    <label for="card_name" class="form-label">Cardholder name</label>
                                    <input type="text" name="card_name" id="card_name" class="form-control"
                                           value="{{ old('card_name') }}" maxlength="100" autocomplete="cc-name" data-card-field>
                                </div>

                                <div class="mb-3">
                                    <label for="card_number" class="form-label">Card number</label>
                                    <input type="text" name="card_number" id="card_number" class="form-control"
                                           inputmode="numeric" maxlength="23" placeholder="4242 4242 4242 4242"
                                           autocomplete="cc-number" data-card-field>
                                </div>

                                <div class="row g-3">
                                    <div class="col-6">
                                        <label for="card_expiry" class="form-label">Expiry (MM/YY)</label>
                                        <input type="text" name="card_expiry" id="card_expiry" class="form-control"
                                               inputmode="numeric" maxlength="5" placeholder="MM/YY"
                                               autocomplete="cc-exp" data-card-field>
                                    </div>
                                    <div class="col-6">
                                        <label for="card_cvc" class="form-label">CVC</label>
                                        <input type="password" name="card_cvc" id="card_cvc" class="form-control"
                                               inputmode="numeric" maxlength="4" placeholder="123"
                                               autocomplete="cc-csc" data-card-field>
                                    </div>
                                </div>

                                @if($driver === 'simulated')
                                    <div class="form-text mt-3">
                                        Demo mode, no real payment. <code>4242 4242 4242 4242</code> succeeds,
                                        <code>4000 0000 0000 0002</code> is declined. Use any future expiry date and any 3-digit CVC.
                                    </div>
                                @endif
                            @else
                                <p class="mb-0">You will be redirected to Stripe's secure page to enter your card details.</p>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- PayPal --}}
                @if(isset($methods['paypal']))
                    <div class="card shadow-sm mb-4 payment-panel" id="panel-paypal">
                        <div class="card-body">
                            <p class="mb-0">
                                You will be redirected to PayPal to approve the payment, then brought back to the shop.
                                @if($driver === 'simulated')
                                    <span class="text-muted">(Demo mode: a fake PayPal page is shown.)</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Cash on delivery --}}
                <div class="card shadow-sm mb-4 payment-panel" id="panel-cod">
                    <div class="card-body">
                        <p class="mb-0">You pay in cash when your order is delivered. Nothing is charged now.</p>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">Back to cart</a>
                    <button type="submit" class="btn btn-success flex-grow-1" id="place-order">Place order</button>
                </div>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">Order summary</div>
                <ul class="list-group list-group-flush">
                    @foreach($items as $item)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $item->product->name }} <span class="text-muted">× {{ $item->quantity }}</span></span>
                            <span>{{ number_format($item->product->price * $item->quantity, 2) }} MAD</span>
                        </li>
                    @endforeach
                    <li class="list-group-item d-flex justify-content-between fs-5 fw-bold">
                        <span>Total</span>
                        <span>{{ number_format($total, 2) }} MAD</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var form = document.getElementById('checkout-form');
            var radios = form.querySelectorAll('input[name="payment_method"]');
            var panels = { card: 'panel-card', paypal: 'panel-paypal', cod: 'panel-cod' };
            var cardFields = form.querySelectorAll('[data-card-field]');

            function refresh() {
                var chosen = form.querySelector('input[name="payment_method"]:checked');
                var method = chosen ? chosen.value : null;

                Object.keys(panels).forEach(function (key) {
                    var panel = document.getElementById(panels[key]);
                    if (panel) { panel.classList.toggle('d-none', key !== method); }
                });

                // Card fields are only sent (and required) when "Card" is selected.
                cardFields.forEach(function (field) {
                    field.disabled = method !== 'card';
                    field.required = method === 'card';
                });
            }

            radios.forEach(function (radio) { radio.addEventListener('change', refresh); });

            var number = document.getElementById('card_number');
            if (number) {
                number.addEventListener('input', function () {
                    var digits = number.value.replace(/\D/g, '').slice(0, 19);
                    number.value = digits.replace(/(.{4})/g, '$1 ').trim();
                });
            }

            var expiry = document.getElementById('card_expiry');
            if (expiry) {
                expiry.addEventListener('input', function () {
                    var digits = expiry.value.replace(/\D/g, '').slice(0, 4);
                    expiry.value = digits.length > 2 ? digits.slice(0, 2) + '/' + digits.slice(2) : digits;
                });
            }

            // Avoid a second click while the first one is being processed.
            form.addEventListener('submit', function () {
                var button = document.getElementById('place-order');
                button.disabled = true;
                button.textContent = 'Processing...';
            });

            refresh();
        })();
    </script>
@endsection
