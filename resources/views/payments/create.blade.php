@extends('layouts.app')

@section('title', 'Complete payment')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <p class="text-primary fw-semibold mb-1">PAYMENT</p>
        <h1 class="h2 mb-4">Complete your order</h1>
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
                <div class="mb-4">
                    <label class="form-label" for="method">Demo payment method</label>
                    <select class="form-select @error('method') is-invalid @enderror" id="method" name="method" required @if ($errors->has('method')) aria-invalid="true" aria-describedby="method-error" @endif>
                        <option value="demo_card" @selected(old('method', 'demo_card') === 'demo_card')>Demo card - simulated success</option>
                        <option value="demo_wallet" @selected(old('method') === 'demo_wallet')>Demo wallet - simulated success</option>
                        <option value="demo_declined" @selected(old('method') === 'demo_declined')>Simulate declined payment</option>
                    </select>
                    @error('method')<div class="invalid-feedback" id="method-error">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary" type="submit">Submit demo payment</button>
                    <a class="btn btn-outline-secondary" href="{{ route('orders.index') }}">Pay later</a>
                </div>
            </form>
        </div></div>
    </div>
</div>
@endsection
