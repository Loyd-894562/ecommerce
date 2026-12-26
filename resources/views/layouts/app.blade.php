@php($brandName = 'Cebu Market')
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#285c4d">
    <title>@yield('title', 'Shop') | {{ $brandName }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/storefront.css') }}" rel="stylesheet">
</head>
<body class="{{ request()->routeIs('home') && ! request()->filled('search') && ! request()->filled('category') ? 'store-home' : '' }}">
<a class="skip-link" href="#main-content">Skip to main content</a>
<div class="announcement-bar">
    <div class="container announcement-bar__inner">Good finds from local sellers, picked for everyday life.</div>
</div>

<nav class="navbar navbar-expand-xl site-navbar">
    <div class="container gap-lg-3">
        <a class="site-brand" href="{{ route('home') }}" aria-label="{{ $brandName }} home">
            <span class="site-brand__mark" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M5 17.5 8.2 6.8l3.7 7.1 4-7.1L19 17.5M6.1 14.1h11.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span class="site-brand__name">Cebu <span>Market</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav site-nav-links me-lg-2">
                <a class="nav-link" href="{{ route('products.index') }}">Shop all</a>
                @auth
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    @if (in_array(auth()->user()->role, ['customer', 'seller', 'admin'], true))
                        <a class="nav-link" href="{{ route('orders.index') }}">Orders</a>
                    @endif
                    @if (in_array(auth()->user()->role, ['seller', 'admin'], true))
                        <a class="nav-link" href="{{ route('manage.products.index') }}">Listings</a>
                    @endif
                    @if (auth()->user()->hasRole('admin'))
                        <a class="nav-link" href="{{ route('manage.shipments.index') }}">Shipments</a>
                    @endif
                    @if (auth()->user()->hasRole('courier'))
                        <a class="nav-link" href="{{ route('courier.shipments.index') }}">Deliveries</a>
                    @endif
                @endauth
            </div>

            <form class="site-search flex-grow-1" method="GET" action="{{ route('products.index') }}" role="search">
                <label class="visually-hidden" for="site-search">Search products</label>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                <input id="site-search" name="search" type="search" value="{{ request('search') }}" placeholder="Search the market">
                <button type="submit">Search</button>
            </form>

            <div class="site-actions ms-lg-2">
                @guest
                    <a class="btn btn-link btn-sm text-decoration-none text-dark" href="{{ route('login') }}">Log in</a>
                    <a class="btn btn-primary btn-sm px-3" href="{{ route('register') }}">Join the market</a>
                @else
                    <span class="site-user">Hi, {{ auth()->user()->name }}</span>
                    @if (auth()->user()->hasRole('customer'))
                        @php($cartItemCount = auth()->user()->cart?->items()->sum('quantity') ?? 0)
                        <a class="cart-link" href="{{ route('cart.index') }}" aria-label="Shopping cart, {{ $cartItemCount }} items">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3.5 4.5h2l2 10.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 1.9-1.4l1.3-6.1H7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="10" cy="20" r="1.1" fill="currentColor"/><circle cx="18" cy="20" r="1.1" fill="currentColor"/></svg>
                            <span class="cart-count">{{ $cartItemCount }}</span>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm" type="submit">Log out</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="container page-shell" id="main-content" tabindex="-1">
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show status-panel" role="status">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger status-panel" role="alert" aria-live="assertive" tabindex="-1">
            <h2 class="h6 mb-0">Please review the form</h2>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="site-footer__inner">
            <a class="site-brand" href="{{ route('home') }}" aria-label="{{ $brandName }} home">
                <span class="site-brand__mark" aria-hidden="true">CM</span>
                <span class="site-brand__name">Cebu <span>Market</span></span>
            </a>
            <p class="site-footer__copy">A little marketplace for useful things, thoughtful makers, and the finds that make everyday life better.</p>
            <a class="btn btn-outline-light btn-sm" href="{{ route('products.index') }}">Explore the shop</a>
        </div>
        <div class="site-footer__bottom"><span>&copy; {{ now()->year }} Cebu Market</span><span>Built for local shopping and seller stories.</span></div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/storefront.js') }}" defer></script>
</body>
</html>
