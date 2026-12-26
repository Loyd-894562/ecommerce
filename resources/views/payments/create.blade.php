@extends('layouts.app')

@section('title', 'Complete payment')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <p class="text-primary fw-semibold mb-1">PAYMENT</p>
        <h1 class="h2 mb-4">Complete your order</h1>
        @include('partials.checkout-steps', ['currentStep' => 3])
        <p class="text-secondary mb-3">Choose how you want to simulate payment, then confirm your order.</p>
        <div class="card mb-4">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between gap-3">
                    <div><span class="muted-label">Order</span><div class="fw-semibold">{{ $order->order_number }}</div></div>
                    <div class="text-start text-md-end"><span class="muted-label">Amount due</span><div class="fs-4 fw-bold">&#8369;{{ number_format((float) $order->total_amount, 2) }}</div></div>
                </div>
                <hr>
                <ul class="mb-0">
                    @foreach ($order->items as $item)
                        <li>{{ $item->product_name }} &times; {{ $item->quantity }} &mdash; &#8369;{{ number_format((float) $item->unit_price * $item->quantity, 2) }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="alert alert-warning" role="note"><strong>Local demo payment.</strong> These options simulate a result. No card or wallet details are collected, and no real payment provider is connected.</div>
        <div class="card"><div class="card-body p-3 p-md-4">
            <form method="POST" action="{{ route('payments.store', $order) }}">
                @csrf
                <fieldset class="mb-4">
                    <legend class="form-label">Choose a demo payment method</legend>
                    @php($selectedMethod = old('method', 'demo_card'))
                    <div class="payment-options @error('method') is-invalid @enderror" @if ($errors->has('method')) aria-describedby="method-error" @endif>
                        <label class="payment-option {{ $selectedMethod === 'demo_card' ? 'is-selected' : '' }}">
                            <input type="radio" name="method" value="demo_card" @checked($selectedMethod === 'demo_card') required>
                            <span class="payment-option__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M3 10h18M7 15h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                            <span><strong>Demo card</strong><small>Simulates a successful card payment</small></span>
                            <span class="payment-option__radio" aria-hidden="true"></span>
                        </label>
                        <label class="payment-option {{ $selectedMethod === 'demo_wallet' ? 'is-selected' : '' }}">
                            <input type="radio" name="method" value="demo_wallet" @checked($selectedMethod === 'demo_wallet')>
                            <span class="payment-option__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 7.5A2.5 2.5 0 0 1 6.5 5H20v14H6.5A2.5 2.5 0 0 1 4 16.5v-9Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M4 8h14a2 2 0 0 1 2 2v2h-4a2 2 0 0 0 0 4h4v2" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M16 14h.01" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg></span>
                            <span><strong>Demo wallet</strong><small>Simulates a successful wallet payment</small></span>
                            <span class="payment-option__radio" aria-hidden="true"></span>
                        </label>
                        <label class="payment-option payment-option--muted {{ $selectedMethod === 'demo_declined' ? 'is-selected' : '' }}">
                            <input type="radio" name="method" value="demo_declined" @checked($selectedMethod === 'demo_declined')>
                            <span class="payment-option__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M20 7v5h-5M4 17v-5h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5 9A7 7 0 0 1 18 6l2 2M4 16l2 2a7 7 0 0 0 12.5-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <span><strong>Try a declined payment</strong><small>For testing how a failed payment is handled</small></span>
                            <span class="payment-option__radio" aria-hidden="true"></span>
                        </label>
                    </div>
                    @error('method')<div class="text-danger small mt-2" id="method-error">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <button class="btn btn-primary checkout-submit" type="submit">Pay &#8369;{{ number_format((float) $order->total_amount, 2) }}</button>
                    <a class="btn btn-outline-secondary" href="{{ route('orders.show', $order) }}">View order and pay later</a>
                </div>
                <p class="small text-secondary mt-3 mb-0">Your order is confirmed for preparation after a successful demo payment.</p>
            </form>
        </div></div>
    </div>
</div>
@endsection
