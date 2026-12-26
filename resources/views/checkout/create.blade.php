@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<p class="text-primary fw-semibold mb-1">CHECKOUT</p>
<h1 class="h2 mb-0">Delivery details</h1>
@include('partials.checkout-steps', ['currentStep' => 2])

<div class="row g-4 align-items-start">
    <aside class="col-lg-5 order-1 order-lg-2" aria-labelledby="checkout-summary-heading">
        <div class="card card-body summary-card checkout-summary p-3 p-md-4">
            <span class="muted-label">Your order</span>
            <h2 class="h5 mt-1" id="checkout-summary-heading">Order summary</h2>
            <div class="summary-total"><span>Total</span><span>&#8369;{{ number_format($cart->calculateTotal(), 2) }}</span></div>
            <div class="summary-row"><span>Subtotal</span><strong>&#8369;{{ number_format($cart->calculateTotal(), 2) }}</strong></div>
            <div class="summary-row"><span>Shipping</span><strong>Included</strong></div>
            <h3 class="checkout-summary__items-heading">Items in this order</h3>
            <div class="checkout-summary__items">
                @foreach ($cart->items as $item)
                    <div class="checkout-summary__item">
                        <span class="checkout-summary__name">{{ $item->product->name }} <span class="text-secondary">&times; {{ $item->quantity }}</span></span>
                        <strong class="checkout-summary__amount">&#8369;{{ number_format((float) $item->product->price * $item->quantity, 2) }}</strong>
                    </div>
                @endforeach
            </div>
            <p class="small text-secondary mt-3 mb-0">Shipping is included. Stock is checked again when you place the order.</p>
        </div>
    </aside>

    <div class="col-lg-7 order-2 order-lg-1">
        <p class="text-secondary mb-3">Add the delivery details for this order. Shipping is included in the total shown above.</p>
        <div class="card"><div class="card-body p-3 p-md-4">
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <fieldset class="checkout-form-section">
                    <legend class="checkout-form-section__legend">Recipient and contact</legend>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="recipient_name">Recipient name</label>
                            <input class="form-control @error('recipient_name') is-invalid @enderror" id="recipient_name" name="recipient_name" autocomplete="name" value="{{ old('recipient_name', auth()->user()->name) }}" required @if ($errors->has('recipient_name')) aria-invalid="true" aria-describedby="recipient-name-error" @endif>
                            @error('recipient_name')<div class="invalid-feedback" id="recipient-name-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Phone number</label>
                            <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" type="tel" autocomplete="tel" value="{{ old('phone', auth()->user()->phone) }}" required @if ($errors->has('phone')) aria-invalid="true" aria-describedby="phone-error" @endif>
                            @error('phone')<div class="invalid-feedback" id="phone-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </fieldset>

                <fieldset class="checkout-form-section">
                    <legend class="checkout-form-section__legend">Delivery address</legend>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="address_line">Street address / house number</label>
                            <input class="form-control @error('address_line') is-invalid @enderror" id="address_line" name="address_line" autocomplete="address-line1" value="{{ old('address_line') }}" required @if ($errors->has('address_line')) aria-invalid="true" aria-describedby="address-line-error" @endif>
                            @error('address_line')<div class="invalid-feedback" id="address-line-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="barangay">Barangay</label>
                            <input class="form-control @error('barangay') is-invalid @enderror" id="barangay" name="barangay" autocomplete="address-level3" value="{{ old('barangay') }}" required @if ($errors->has('barangay')) aria-invalid="true" aria-describedby="barangay-error" @endif>
                            @error('barangay')<div class="invalid-feedback" id="barangay-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="city">City</label>
                            <input class="form-control @error('city') is-invalid @enderror" id="city" name="city" autocomplete="address-level2" value="{{ old('city') }}" required @if ($errors->has('city')) aria-invalid="true" aria-describedby="city-error" @endif>
                            @error('city')<div class="invalid-feedback" id="city-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="province">Province</label>
                            <input class="form-control @error('province') is-invalid @enderror" id="province" name="province" autocomplete="address-level1" value="{{ old('province') }}" required @if ($errors->has('province')) aria-invalid="true" aria-describedby="province-error" @endif>
                            @error('province')<div class="invalid-feedback" id="province-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="postal_code">Postal code <span class="text-secondary fw-normal">(optional)</span></label>
                            <input class="form-control @error('postal_code') is-invalid @enderror" id="postal_code" name="postal_code" autocomplete="postal-code" value="{{ old('postal_code') }}" @if ($errors->has('postal_code')) aria-invalid="true" aria-describedby="postal-code-error" @endif>
                            @error('postal_code')<div class="invalid-feedback" id="postal-code-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </fieldset>
                <div class="mt-3 mb-4">
                    <label class="form-label" for="notes">Delivery notes <span class="text-secondary fw-normal">(optional)</span></label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" @if ($errors->has('notes')) aria-invalid="true" aria-describedby="notes-error" @endif>{{ old('notes') }}</textarea>
                    @error('notes')<div class="invalid-feedback" id="notes-error">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
                    <button class="btn btn-primary checkout-submit" type="submit">Continue to payment</button>
                    <a class="checkout-back-link text-decoration-none fw-semibold" href="{{ route('cart.index') }}">Back to cart</a>
                </div>
            </form>
        </div></div>
    </div>
</div>
@endsection
