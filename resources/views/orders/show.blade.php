@extends('layouts.app')

@section('title', 'Order '.$order->order_number)

@section('content')
@php
    $orderStages = [
        'pending_payment' => ['label' => 'Payment', 'description' => 'Complete payment to send your order for preparation.'],
        'processing' => ['label' => 'Preparing', 'description' => 'The seller is preparing the items in your order.'],
        'ready_for_shipment' => ['label' => 'Ready to ship', 'description' => 'Your order is packed and waiting for courier pickup.'],
        'in_transit' => ['label' => 'On the way', 'description' => 'The courier is delivering your order.'],
        'delivered' => ['label' => 'Delivered', 'description' => 'Your order has been delivered.'],
    ];
    $currentStage = array_search($order->status, array_keys($orderStages), true);
    $currentStage = $currentStage === false ? 0 : $currentStage;
    $statusCopy = [
        'pending_payment' => ['title' => 'Payment is needed', 'body' => 'Complete the demo payment to confirm this order and send it to the seller.'],
        'processing' => ['title' => 'Your order is confirmed', 'body' => 'The seller has received your order and is getting it ready.'],
        'ready_for_shipment' => ['title' => 'Your order is ready to ship', 'body' => 'A courier will take over the delivery once the shipment is picked up.'],
        'in_transit' => ['title' => 'Your order is on the way', 'body' => 'Follow the shipment details below while the courier delivers your order.'],
        'delivered' => ['title' => 'Your order was delivered', 'body' => 'We hope you enjoy your finds. You can now leave a review for products in this order.'],
    ];
    $currentCopy = $statusCopy[$order->status] ?? ['title' => 'Order update', 'body' => 'See the order details below for the latest information.'];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <a class="text-decoration-none fw-semibold" href="{{ route('orders.index') }}">&larr; Your orders</a>
        <p class="text-primary fw-semibold mt-3 mb-1">ORDER DETAILS</p>
        <h1 class="h2 mb-1">{{ $order->order_number }}</h1>
        <p class="text-secondary mb-0">Placed {{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
    </div>
    <span class="badge fs-6 text-bg-light border">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span>
</div>

<div class="order-next-step mb-4">
    <span class="muted-label">{{ $order->status === 'delivered' ? 'COMPLETE' : 'WHAT HAPPENS NEXT' }}</span>
    <h2 class="h4 mt-2 mb-1">{{ $currentCopy['title'] }}</h2>
    <p class="mb-0">{{ $currentCopy['body'] }}</p>
    @if (auth()->user()->hasRole('customer') && $order->status === 'pending_payment')
        <a class="btn btn-primary mt-3" href="{{ route('payments.create', $order) }}">Continue to payment</a>
    @elseif (auth()->user()->hasRole('customer') && $order->status === 'delivered')
        <a class="btn btn-primary mt-3" href="{{ route('products.index') }}">Continue shopping</a>
    @endif
</div>

<section class="order-progress mb-4" aria-labelledby="order-progress-heading">
    <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3">
        <h2 class="h5 mb-0" id="order-progress-heading">Order progress</h2>
        @if ($order->shipment?->delivered_at)
            <span class="small text-secondary">Delivered {{ $order->shipment->delivered_at->format('M j, Y') }}</span>
        @endif
    </div>
    <ol class="order-timeline">
        @foreach ($orderStages as $status => $stage)
            <li class="order-timeline__step {{ $loop->index < $currentStage ? 'is-done' : '' }} {{ $loop->index === $currentStage ? 'is-current' : '' }}">
                <span class="order-timeline__marker" aria-hidden="true">@if ($loop->index < $currentStage)&#10003;@else{{ $loop->iteration }}@endif</span>
                <div class="order-timeline__copy">
                    <strong>{{ $stage['label'] }}</strong>
                    <span>{{ $stage['description'] }}</span>
                </div>
            </li>
        @endforeach
    </ol>
</section>

<div class="row g-4 align-items-start">
    <div class="col-lg-7">
        <section class="card mb-4" aria-labelledby="order-items-heading">
            <div class="card-body p-3 p-md-4">
                <h2 class="h5 mb-3" id="order-items-heading">Items in your order</h2>
                @foreach ($order->items as $item)
                    <div class="d-flex justify-content-between gap-3 border-bottom py-3">
                        <div>
                            <div class="fw-semibold">{{ $item->product_name }}</div>
                            <div class="small text-secondary">Qty {{ $item->quantity }} &middot; &#8369;{{ number_format((float) $item->unit_price, 2) }} each</div>
                        </div>
                        <strong class="text-nowrap">&#8369;{{ number_format((float) $item->unit_price * $item->quantity, 2) }}</strong>
                    </div>
                @endforeach
                <div class="d-flex justify-content-between pt-3"><span>Subtotal</span><strong>&#8369;{{ number_format((float) $order->subtotal, 2) }}</strong></div>
                <div class="d-flex justify-content-between"><span>Shipping</span><strong>&#8369;{{ number_format((float) $order->shipping_fee, 2) }}</strong></div>
                <div class="d-flex justify-content-between pt-2 fs-5"><span>Total</span><strong>&#8369;{{ number_format((float) $order->total_amount, 2) }}</strong></div>
            </div>
        </section>

        @if ($order->shipment)
            <section class="card mb-4" aria-labelledby="shipment-heading">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 mb-3" id="shipment-heading">Delivery tracking</h2>
                    <div class="row g-3">
                        <div class="col-sm-6"><span class="muted-label">SHIPMENT STATUS</span><div class="fw-semibold mt-1">{{ str_replace('_', ' ', ucfirst($order->shipment->status)) }}</div></div>
                        <div class="col-sm-6"><span class="muted-label">TRACKING NUMBER</span><div class="fw-semibold mt-1">{{ $order->shipment->tracking_number ?: 'Will be added when available' }}</div></div>
                        <div class="col-sm-6"><span class="muted-label">COURIER</span><div class="fw-semibold mt-1">{{ $order->shipment->courier?->name ?? 'Not assigned yet' }}</div></div>
                        @if ($order->shipment->shipped_at)
                            <div class="col-sm-6"><span class="muted-label">SHIPPED</span><div class="fw-semibold mt-1">{{ $order->shipment->shipped_at->format('M j, Y') }}</div></div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        @if ($order->payments->isNotEmpty())
            <section class="card" aria-labelledby="payments-heading">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 mb-3" id="payments-heading">Payment activity</h2>
                    @foreach ($order->payments as $payment)
                        <div class="d-flex justify-content-between flex-wrap gap-2 border-bottom py-2">
                            <span>{{ ucfirst(str_replace('_', ' ', $payment->method)) }} &middot; {{ ucfirst($payment->status) }}</span>
                            <strong>&#8369;{{ number_format((float) $payment->amount, 2) }}</strong>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <aside class="col-lg-5" aria-label="Delivery and order actions">
        <section class="card card-body mb-4">
            <h2 class="h5">Delivery address</h2>
            <p class="mb-1 fw-semibold">{{ $order->recipient_name }}</p>
            <p class="mb-1">{{ $order->address_line }}</p>
            <p class="mb-1">{{ $order->barangay }}, {{ $order->city }}</p>
            <p class="mb-1">{{ $order->province }} {{ $order->postal_code }}</p>
            <p class="mb-0">{{ $order->phone }}</p>
            @if ($order->notes)
                <hr>
                <p class="small text-secondary mb-0"><strong>Delivery note:</strong> {{ $order->notes }}</p>
            @endif
        </section>

        @if (in_array(auth()->user()->role, ['seller', 'admin'], true) && $order->status === 'processing')
            <form method="POST" action="{{ route('orders.fulfill', $order) }}">
                @csrf
                <button class="btn btn-primary w-100" type="submit">Mark ready for dispatch</button>
            </form>
        @endif
        @if (auth()->user()->hasRole('admin') && $order->shipment)
            <a class="btn btn-outline-primary w-100 mt-3" href="{{ route('manage.shipments.edit', $order->shipment) }}">Assign courier</a>
        @endif
    </aside>
</div>
@endsection
