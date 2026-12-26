@extends('layouts.app')

@section('title', $product->name)

@section('content')
<nav aria-label="Breadcrumb" class="mb-4">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a class="text-decoration-none" href="{{ route('products.index') }}">Shop</a></li>
        @if ($product->category)
            <li class="breadcrumb-item"><a class="text-decoration-none" href="{{ route('products.index', ['category' => $product->category_id]) }}">{{ $product->category->name }}</a></li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
    </ol>
</nav>

<section class="row g-4 g-xl-5 align-items-start" aria-labelledby="product-title" data-reveal>
    <div class="col-lg-6">
        <div class="product-detail-art-wrap">
            @if ($product->image_path)
                <button class="product-detail-image-trigger" type="button" data-product-image-open aria-label="View a larger photo of {{ $product->name }}" aria-haspopup="dialog">
                    @include('products._product-art', ['product' => $product, 'modifier' => 'product-detail-art-photo', 'loading' => 'eager', 'fetchPriority' => 'high', 'sizes' => '(max-width: 991px) 100vw, 50vw'])
                    <span class="product-detail-image-hint" aria-hidden="true">View larger</span>
                </button>
            @else
                @include('products._product-art', ['product' => $product, 'modifier' => 'product-detail-art-photo', 'loading' => 'eager', 'fetchPriority' => 'high', 'sizes' => '(max-width: 991px) 100vw, 50vw'])
            @endif
        </div>
    </div>
    <div class="col-lg-6">
        <div class="product-detail">
            <span class="muted-label">{{ $product->category?->name ?? 'Everyday find' }}</span>
            <h1 class="display-6 fw-bold mt-2 mb-2" id="product-title">{{ $product->name }}</h1>
            <p class="text-secondary mb-3">Thoughtfully listed by <strong class="text-dark">{{ $product->seller->name }}</strong></p>

            @if ($product->reviews_count > 0)
                <div class="detail-chip mb-2" aria-label="Rated {{ number_format((float) $product->reviews_avg_rating, 1) }} out of 5">
                    <span class="text-warning" aria-hidden="true">&#9733;</span>
                    {{ number_format((float) $product->reviews_avg_rating, 1) }}
                    <a class="text-decoration-none" href="#reviews">({{ $product->reviews_count }} {{ \Illuminate\Support\Str::plural('review', $product->reviews_count) }})</a>
                </div>
            @else
                <span class="detail-chip mb-2">Be the first to review</span>
            @endif

            <p class="product-detail__price">&#8369;{{ number_format((float) $product->price, 2) }}</p>
            <p class="text-secondary lh-lg">{{ $product->description ?: 'A useful everyday find from one of our local sellers.' }}</p>

            <div class="product-detail__meta">
                <span class="detail-chip">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    {{ $product->stock_quantity > 0 ? $product->stock_quantity.' available' : 'Out of stock' }}
                </span>
                <span class="detail-chip">Shipping included</span>
            </div>

            @if ($product->status !== 'active')
                <div class="alert alert-secondary" role="status">This listing is currently inactive and cannot be purchased.</div>
            @elseif ($product->stock_quantity > 0)
                @auth
                    @if (auth()->user()->hasRole('customer'))
                        <form class="row g-2 align-items-end" method="POST" action="{{ route('cart.items.store') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="col-auto quantity-control">
                                <label class="form-label" for="quantity">Quantity</label>
                                <input class="form-control" id="quantity" name="quantity" type="number" min="1" max="{{ min(100, $product->stock_quantity) }}" value="{{ old('quantity', 1) }}" required>
                            </div>
                            <div class="col">
                                <button class="btn btn-primary w-100 py-2" type="submit">Add to cart</button>
                            </div>
                        </form>
                        <p class="small text-secondary mt-2 mb-0">Stock is confirmed again at checkout.</p>
                    @else
                        <div class="alert alert-light border small mb-0" role="note">This signed-in account is for {{ auth()->user()->role }} tasks. Use a customer account to purchase this item.</div>
                    @endif
                @else
                    <a class="btn btn-primary px-4" href="{{ route('login') }}">Log in to add to cart</a>
                @endauth
            @else
                <button class="btn btn-outline-secondary" type="button" disabled>Currently unavailable</button>
            @endif

            @if ($canManage)
                <div class="detail-divider"></div>
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('manage.products.edit', $product) }}">Edit this listing</a>
            @endif
        </div>
    </div>
</section>

@if ($product->image_path)
    <dialog class="product-image-dialog" data-product-image-dialog aria-label="Larger product photo">
        <div class="product-image-dialog__content">
            <button class="product-image-dialog__close" type="button" data-product-image-close>Close photo</button>
            <img data-product-image-dialog-img alt="{{ $product->name }}">
        </div>
    </dialog>
@endif

<section class="review-section" id="reviews" aria-labelledby="reviews-heading" data-reveal>
    <div class="section-heading">
        <div><span class="muted-label">From the community</span><h2 id="reviews-heading">Customer reviews</h2></div>
        @if ($product->reviews_count > 0)
            <span class="detail-chip"><span class="text-warning" aria-hidden="true">&#9733;</span> {{ number_format((float) $product->reviews_avg_rating, 1) }} average</span>
        @endif
    </div>

    @auth
        @if (auth()->user()->hasRole('customer') && $canReview)
            <div class="card card-body mb-4 p-3 p-md-4">
                <h3 class="h5">{{ $myReview ? 'Update your review' : 'Share your experience' }}</h3>
                <p class="text-secondary small">Reviews are available after an order has been delivered.</p>
                <form method="POST" action="{{ route('reviews.store', $product) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3"><label class="form-label" for="rating">Your rating</label><select class="form-select" id="rating" name="rating" required>@foreach (range(5, 1) as $rating)<option value="{{ $rating }}" @selected(old('rating', $myReview?->rating) == $rating)>{{ $rating }} out of 5</option>@endforeach</select></div>
                        <div class="col-md-9"><label class="form-label" for="comment">Your review <span class="text-secondary fw-normal">(optional)</span></label><textarea class="form-control" id="comment" name="comment" rows="3" maxlength="2000">{{ old('comment', $myReview?->comment) }}</textarea></div>
                    </div>
                    <button class="btn btn-primary mt-3 px-4" type="submit">Save review</button>
                </form>
            </div>
        @endif
    @endauth

    <div class="row g-3">
        @forelse ($reviews as $review)
            <div class="col-md-6">
                <article class="card card-body h-100 p-3 p-md-4">
                    <div class="d-flex justify-content-between gap-3"><strong>{{ $review->user->name }}</strong><span class="text-warning" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span></div>
                    <p class="text-secondary mb-0 mt-2">{{ $review->comment ?: 'No written comment.' }}</p>
                    @auth
                        @if ($review->user_id === auth()->id())
                            <form class="mt-3" method="POST" action="{{ route('reviews.destroy', $review) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-secondary" type="submit">Remove my review</button></form>
                        @endif
                    @endauth
                </article>
            </div>
        @empty
            <div class="col-12"><div class="card card-body py-4"><p class="text-secondary mb-0">No reviews yet. Delivered customers can share the first one.</p></div></div>
        @endforelse
    </div>
    @if ($reviews->hasPages())
        <div class="mt-4">{{ $reviews->links('pagination::bootstrap-5') }}</div>
    @endif
</section>
@endsection
