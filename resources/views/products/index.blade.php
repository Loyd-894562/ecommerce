@extends('layouts.app')

@section('title', 'Shop local finds')

@section('content')
@if (request()->routeIs('home') && ! request()->filled('search') && ! request()->filled('category'))
    <section class="store-hero" aria-labelledby="store-hero-title">
        <video class="store-hero__video" muted loop playsinline preload="none" poster="{{ asset('images/cebu-market-products-poster.jpg') }}" aria-hidden="true" tabindex="-1">
            <source src="{{ asset('videos/cebu-market-products.mp4') }}" type="video/mp4">
        </video>
        <div class="store-hero__scrim" aria-hidden="true"></div>
        <div class="store-hero__inner">
            <div class="store-hero__copy" data-reveal>
                <span class="store-hero__eyebrow">Cebu Market · Local finds</span>
                <h1 id="store-hero-title">Useful finds, for every day.</h1>
                <p>Explore products for home, work, and days out, from local sellers.</p>
                <a class="btn store-hero__cta px-4 py-2" href="#catalog">Browse products</a>
            </div>
        </div>
        <a class="store-hero__scroll" href="#home-discovery" aria-label="Scroll to browse categories">
            <span>Explore the market</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4v15m0 0 6-6m-6 6-6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </section>
@endif

@if (request()->routeIs('home') && ! request()->filled('search') && ! request()->filled('category'))
    <section class="store-discovery" id="home-discovery" aria-labelledby="discovery-heading">
        <div class="store-discovery__inner">
            <div class="store-discovery__intro" data-reveal>
                <span class="store-discovery__eyebrow">Good things, found nearby</span>
                <h2 id="discovery-heading">Find something for every part of your day.</h2>
            </div>
@endif

<section class="{{ request()->routeIs('home') && ! request()->filled('search') && ! request()->filled('category') ? 'store-home-categories' : '' }}" aria-labelledby="category-heading">
    <div class="section-heading" data-reveal>
        <div><span class="muted-label">A little bit of everything</span><h2 id="category-heading">Browse by category</h2></div>
    </div>
    <div class="category-carousel" data-category-carousel>
        <button class="category-carousel__control category-carousel__control--previous" type="button" aria-label="Scroll categories left" aria-controls="category-strip" hidden>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m15 18-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <nav class="category-strip" id="category-strip" aria-label="Shop by category" tabindex="0">
            <a class="category-pill {{ request('category') ? '' : 'is-active' }}" href="{{ route('products.index', request('search') ? ['search' => request('search')] : []) }}">All finds</a>
            @foreach ($categories as $category)
                <a class="category-pill {{ (string) request('category') === (string) $category->id ? 'is-active' : '' }}" href="{{ route('products.index', array_filter(['search' => request('search'), 'category' => $category->id])) }}">{{ $category->name }}</a>
            @endforeach
        </nav>
        <button class="category-carousel__control category-carousel__control--next" type="button" aria-label="Scroll categories right" aria-controls="category-strip" hidden>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </div>
</section>

@if (request()->routeIs('home') && ! request()->filled('search') && ! request()->filled('category'))
        </div>
    </section>
@endif

<section id="catalog" aria-labelledby="catalog-heading" data-reveal>
    <div class="section-heading">
        <div><span class="muted-label">The latest from our sellers</span><h2 id="catalog-heading">{{ request('search') ? 'Search results for “'.request('search').'”' : 'Fresh finds' }}</h2></div>
        @auth
            @if (in_array(auth()->user()->role, ['seller', 'admin'], true))
                <a class="btn btn-outline-primary btn-sm" href="{{ route('manage.products.index') }}">Manage listings</a>
            @endif
        @endauth
    </div>

    <div class="catalog-toolbar">
        <span class="catalog-count">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('find', $products->total()) }} to explore</span>
        <form class="d-flex flex-wrap align-items-center gap-2" method="GET" action="{{ route('products.index') }}">
            @if (request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
            @if (request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
            <label class="visually-hidden" for="sort">Sort products</label>
            <select class="form-select sort-select" id="sort" name="sort">
                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Sort: newest</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
            </select>
            <button class="btn btn-outline-primary btn-sm px-3" type="submit">Apply</button>
        </form>
    </div>

    <div class="row product-grid">
        @forelse ($products as $product)
            <div class="col-6 col-md-4 col-xl-3" data-reveal style="--reveal-delay: {{ min(($loop->index % 8) * 35, 245) }}ms">
                <article class="product-card">
                    <a class="product-card__visual" href="{{ route('products.show', $product) }}" aria-label="View {{ $product->name }}">
                        @include('products._product-art', ['product' => $product])
                        @if ($product->stock_quantity < 1)
                            <span class="product-badge">Sold out</span>
                        @endif
                    </a>
                    <div class="product-card__body">
                        <span class="product-card__category">{{ $product->category?->name ?? 'Everyday find' }}</span>
                        <h3 class="product-card__name"><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
                        <p class="product-card__seller">From {{ $product->seller->name }}</p>
                        <div class="product-card__buy">
                            <span class="product-card__price">&#8369;{{ number_format((float) $product->price, 2) }}</span>
                            <span class="product-card__stock">{{ $product->stock_quantity > 0 ? $product->stock_quantity.' in stock' : 'Currently unavailable' }}</span>
                        </div>
                        @auth
                            @if (auth()->user()->hasRole('customer') && $product->stock_quantity > 0)
                                <form method="POST" action="{{ route('cart.items.store') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button class="btn btn-primary product-card__button" type="submit">Add to cart</button>
                                </form>
                            @elseif ($product->stock_quantity < 1)
                                <button class="btn btn-outline-secondary product-card__button" type="button" disabled>Out of stock</button>
                            @else
                                <a class="btn btn-outline-primary product-card__button" href="{{ route('products.show', $product) }}">View details</a>
                            @endif
                        @else
                            <a class="btn btn-outline-primary product-card__button" href="{{ route('products.show', $product) }}">View details</a>
                        @endauth
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card card-body text-center py-5">
                    <span class="muted-label mb-2">No match this time</span>
                    <h2 class="h4">No products found</h2>
                    <p class="text-secondary mb-3">Try another product name, detail, category, or seller, or clear the filters to see every listing.</p>
                    <a class="btn btn-primary align-self-center px-4" href="{{ route('products.index') }}">Clear filters</a>
                </div>
            </div>
        @endforelse
    </div>

    @if ($products->hasPages())
        <div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
    @endif
</section>
@endsection
