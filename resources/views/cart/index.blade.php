@extends('layouts.app')

@section('title', 'Your shopping cart')

@section('content')
<div class="section-heading mb-0">
    <div><span class="muted-label">Your picks</span><h1 class="h2 mt-1 mb-0">Shopping cart</h1></div>
    <a class="btn btn-outline-primary btn-sm cart-page__browse" href="{{ route('products.index') }}">Keep browsing</a>
</div>

@include('partials.checkout-steps', ['currentStep' => 1])

@if ($cart->items->isEmpty())
    <div class="card card-body align-items-center py-5 text-center">
        <div class="product-art product-art--bags-and-accessories empty-cart-art mb-4" aria-hidden="true">
            <svg class="product-art__icon" viewBox="0 0 96 96"><path d="M28 38h40l6 42H22l6-42Z"/><path d="M37 38v-8a11 11 0 0 1 22 0v8"/><path d="M36 54h24M36 64h16"/></svg>
        </div>
        <span class="muted-label mb-2">A good find is waiting</span>
        <h2 class="h4">Your cart is empty</h2>
        <p class="text-secondary mb-3">Browse the market and add something useful, lovely, or a little bit of both.</p>
        <a class="btn btn-primary px-4" href="{{ route('products.index') }}">Explore the shop</a>
    </div>
@else
    <div class="row g-4 align-items-start">
        <aside class="col-lg-4 order-1 order-lg-2" aria-labelledby="cart-summary-heading">
            <div class="card card-body summary-card p-3 p-md-4">
                <h2 class="h4 mt-1" id="cart-summary-heading">Order summary</h2>
                <div class="summary-row"><span>Subtotal</span><strong>&#8369;{{ number_format($cart->calculateTotal(), 2) }}</strong></div>
                <div class="summary-row"><span>Shipping</span><strong>Included</strong></div>
                <div class="summary-total"><span>Total</span><span>&#8369;{{ number_format($cart->calculateTotal(), 2) }}</span></div>
                <p class="small text-secondary mt-3">Stock is checked again at checkout. Payment is simulated for this demo.</p>
                <a class="btn btn-primary w-100 py-2" href="{{ route('checkout.create') }}">Continue to delivery</a>
                <div class="text-center small text-secondary mt-3">No payment details are collected on this screen.</div>
            </div>
        </aside>

        <div class="col-lg-8 order-2 order-lg-1">
            <div class="card overflow-hidden">
                @foreach ($cart->items as $item)
                    <article class="cart-item">
                        <a class="cart-item__visual" href="{{ route('products.show', $item->product) }}" aria-label="View {{ $item->product->name }}">
                            @include('products._product-art', ['product' => $item->product, 'modifier' => 'product-art--compact'])
                        </a>
                        <div>
                            <span class="product-card__category">{{ $item->product->category?->name ?? 'Everyday find' }}</span>
                            <h2 class="h6 mb-1"><a class="cart-item__title" href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a></h2>
                            <span class="cart-item__price">&#8369;{{ number_format((float) $item->product->price, 2) }} each</span>
                            <div class="cart-item__controls">
                                <form class="d-flex align-items-center gap-2" method="POST" action="{{ route('cart.items.update', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label class="visually-hidden" for="quantity-{{ $item->id }}">Quantity for {{ $item->product->name }}</label>
                                    <input class="form-control form-control-sm cart-item__quantity" id="quantity-{{ $item->id }}" name="quantity" type="number" min="1" max="100" value="{{ $item->quantity }}">
                                    <button class="btn btn-sm btn-outline-secondary cart-item__action" type="submit">Update</button>
                                </form>
                                <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-link text-secondary cart-item__remove" type="submit">Remove</button>
                                </form>
                            </div>
                        </div>
                        <div class="cart-item__total">&#8369;{{ number_format((float) $item->product->price * $item->quantity, 2) }}</div>
                    </article>
                @endforeach
            </div>
            <a class="cart-page__continue mt-3 text-decoration-none fw-semibold" href="{{ route('products.index') }}">&larr; Continue shopping</a>
        </div>

    </div>
@endif
@endsection
