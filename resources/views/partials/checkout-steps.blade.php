@php
    $steps = [
        1 => 'Cart',
        2 => 'Delivery',
        3 => 'Payment',
    ];
@endphp

<nav class="cart-stepper" aria-label="Checkout progress">
    @foreach ($steps as $step => $label)
        @if ($step > 1)
            <span class="cart-stepper__line" aria-hidden="true"></span>
        @endif
        <span class="cart-stepper__step {{ $step === $currentStep ? 'is-current' : '' }} {{ $step < $currentStep ? 'is-complete' : '' }}" @if ($step === $currentStep) aria-current="step" @endif>
            <span class="cart-stepper__number">{{ $step < $currentStep ? '✓' : $step }}</span>
            {{ $label }}
        </span>
    @endforeach
</nav>
