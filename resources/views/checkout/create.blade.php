@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="row g-4 align-items-start">
    <div class="col-lg-7">
        <p class="text-primary fw-semibold mb-1">CHECKOUT</p>
        <h1 class="h2 mb-4">Delivery details</h1>
        @include('partials.checkout-steps', ['currentStep' => 2])
        <p class="text-secondary mb-3">Tell us where to send your order. You can review the total before the demo payment.</p>
        <div class="card"><div class="card-body p-3 p-md-4">
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="recipient_name">Recipient name</label>
                    <input class="form-control @error('recipient_name') is-invalid @enderror" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required @if ($errors->has('recipient_name')) aria-invalid="true" aria-describedby="recipient-name-error" @endif>
                    @error('recipient_name')<div class="invalid-feedback" id="recipient-name-error">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="phone">Phone</label>
                    <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" type="tel" autocomplete="tel" value="{{ old('phone', auth()->user()->phone) }}" required @if ($errors->has('phone')) aria-invalid="true" aria-describedby="phone-error" @endif>
                    @error('phone')<div class="invalid-feedback" id="phone-error">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="address_line">Street address / house number</label>
                    <input class="form-control @error('address_line') is-invalid @enderror" id="address_line" name="address_line" autocomplete="street-address" value="{{ old('address_line') }}" required @if ($errors->has('address_line')) aria-invalid="true" aria-describedby="address-line-error" @endif>
                    @error('address_line')<div class="invalid-feedback" id="address-line-error">{{ $message }}</div>@enderror
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="barangay">Barangay</label>
                        <input class="form-control @error('barangay') is-invalid @enderror" id="barangay" name="barangay" value="{{ old('barangay') }}" required @if ($errors->has('barangay')) aria-invalid="true" aria-describedby="barangay-error" @endif>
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
                <div class="mt-3 mb-4">
                    <label class="form-label" for="notes">Delivery notes <span class="text-secondary fw-normal">(optional)</span></label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" @if ($errors->has('notes')) aria-invalid="true" aria-describedby="notes-error" @endif>{{ old('notes') }}</textarea>
                    @error('notes')<div class="invalid-feedback" id="notes-error">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
                    <button class="btn btn-primary checkout-submit" type="submit">Continue to payment</button>
                    <a class="text-decoration-none fw-semibold" href="{{ route('cart.index') }}">Back to cart</a>
                </div>
            </form>
        </div></div>
    </div>
    <aside class="col-lg-5" aria-labelledby="checkout-summary-heading">
        <div class="card card-body">
            <h2 class="h5" id="checkout-summary-heading">Items in your order</h2>
            @foreach ($cart->items as $item)
                <div class="d-flex justify-content-between align-items-start gap-3 border-bottom py-2">
                    <span>{{ $item->product->name }} &times; {{ $item->quantity }}</span>
                    <strong class="text-nowrap">&#8369;{{ number_format((float) $item->product->price * $item->quantity, 2) }}</strong>
                </div>
            @endforeach
            <div class="d-flex justify-content-between pt-3 fs-5"><span>Total</span><strong>&#8369;{{ number_format($cart->calculateTotal(), 2) }}</strong></div>
            <p class="small text-secondary mt-2 mb-0">Stock is checked again when you place the order.</p>
        </div>
    </aside>
</div>
@endsection
