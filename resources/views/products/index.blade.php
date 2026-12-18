@extends('layouts.app')

@section('title', 'Shop local finds')

@section('content')
@if (! request()->filled('search') && ! request()->filled('category'))
    <section class="store-hero" aria-labelledby="store-hero-title">
        <div class="store-hero__copy">
            <span class="store-hero__eyebrow">The Cebu Market edit</span>
            <h1 id="store-hero-title">Good things.<br>Better finds.</h1>
            <p>Meet useful, lovely things from local sellers. Find a new favorite for your home, your desk, and everywhere in between.</p>
            <a class="btn btn-primary px-4 py-2" href="#catalog">Explore the shop</a>
            <div class="store-hero__note">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 2.1 5.8L20 11l-5.9 2.2L12 19l-2.1-5.8L4 11l5.9-2.2L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m19 17 .8 2.2L22 20l-2.2.8L19 23l-.8-2.2L16 20l2.2-.8L19 17Z" fill="currentColor"/></svg>
                Small-shop spirit. Thoughtful everyday picks.
            </div>
        </div>
        <div class="store-hero__art" aria-hidden="true">
            <div class="hero-orbit"></div>
            <span class="hero-spark">✳</span>
            <div class="hero-bag"><span class="hero-bag__mark">c</span></div>
            <div class="hero-sticker">Local<br>good finds</div>
        </div>
    </section>
@endif

<section aria-labelledby="category-heading">
    <div class="section-heading">
        <div><span class="muted-label">A little bit of everything</span><h2 id="category-heading">Browse by category</h2></div>
    </div>
    <nav class="category-strip" aria-label="Shop by category">
        <a class="category-pill {{ request('category') ? '' : 'is-active' }}" href="{{ route('products.index', request('search') ? ['search' => request('search')] : []) }}">All finds</a>
        @foreach ($categories as $category)
            <a class="category-pill {{ (string) request('category') === (string) $category->id ? 'is-active' : '' }}" href="{{ route('products.index', array_filter(['search' => request('search'), 'category' => $category->id])) }}">{{ $category->name }}</a>
        @endforeach
    </nav>
</section>

<section id="catalog" aria-labelledby="catalog-heading">
    <div class="section-heading">
        <div><span class="muted-label">The latest from our sellers</span><h2 id="catalog-heading">{{ request('search') ? 'Search results' : 'Fresh finds' }}</h2></div>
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
            <div class="col-6 col-md-4 col-xl-3">
                <article class="product-card">
                    <a class="product-card__visual" href="{{ route('products.show', $product) }}" aria-label="View {{ $product->name }}">
                        @include('products._product-art', ['product' => $product])
                        @if ($product->stock_quantity > 0 && $product->stock_quantity <= 4)
                            <span class="product-badge">Only {{ $product->stock_quantity }} left</span>
                        @elseif ($product->stock_quantity < 1)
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
                    <p class="text-secondary mb-3">Try a different search or category, or clear the filters to see every listing.</p>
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
