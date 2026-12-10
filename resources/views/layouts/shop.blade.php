<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'L.Achraf SHOP')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

@php
    $cartCount = auth()->check()
        ? (int) \Illuminate\Support\Facades\DB::table('cart_items')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->where('carts.user_id', auth()->id())
            ->sum('cart_items.quantity')
        : 0;
@endphp

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('products.index') }}">L.Achraf SHOP</a>

        <div class="ms-auto d-flex align-items-center gap-2">
            @auth
                @can('access-admin')
                    <a class="btn btn-warning btn-sm" href="{{ route('admin.dashboard') }}">Admin dashboard</a>
                @endcan

                <a class="btn btn-outline-light btn-sm" href="{{ route('orders.index') }}">My orders</a>

                <a class="btn btn-outline-light btn-sm" href="{{ route('cart.index') }}">
                    Cart
                    @if($cartCount > 0)
                        <span class="badge text-bg-light">{{ $cartCount }}</span>
                    @endif
                </a>

                <span class="text-white">{{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @else
                <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a>
                @if(Route::has('register'))
                    <a class="btn btn-light btn-sm" href="{{ route('register') }}">Register</a>
                @endif
            @endauth
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

</body>
</html>
