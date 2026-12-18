@php
    $artCategory = strtolower($product->category?->name ?? 'everyday');
    $artSlug = \Illuminate\Support\Str::slug($product->category?->name ?? 'everyday');
    $artModifier = $modifier ?? '';
    $artLoading = $loading ?? 'lazy';
    $artFetchPriority = $fetchPriority ?? 'auto';
    $artSizes = $sizes ?? '(max-width: 575px) 50vw, (max-width: 991px) 33vw, 330px';
    $legacyDemoImages = [
        '/images/products/earbuds.jpg' => '/images/products/earbuds-900.webp',
        '/images/products/keyboard.jpg' => '/images/products/keyboard-900.webp',
        '/images/products/backpack.jpg' => '/images/products/backpack-900.webp',
        '/images/products/coffee-set.jpg' => '/images/products/coffee-set-900.webp',
        '/images/products/water-bottle.jpg' => '/images/products/water-bottle-900.webp',
        '/images/products/desk-lamp.jpg' => '/images/products/desk-lamp-900.webp',
        '/images/products/running-pack.jpg' => '/images/products/running-pack-900.webp',
        '/images/products/notebooks.jpg' => '/images/products/notebooks-900.webp',
    ];
    $artImagePath = $legacyDemoImages[(string) $product->image_path] ?? (string) $product->image_path;
    $hasResponsiveDemoImages = str_starts_with($artImagePath, '/images/products/')
        && str_ends_with($artImagePath, '-900.webp');
    $artImageBase = $hasResponsiveDemoImages ? substr($artImagePath, 0, -9) : null;
@endphp

@if ($product->image_path)
    <img class="product-card__image {{ $artModifier }}" src="{{ asset($artImagePath) }}" @if ($hasResponsiveDemoImages) srcset="{{ asset($artImageBase.'-450.webp') }} 450w, {{ asset($artImagePath) }} 900w" sizes="{{ $artSizes }}" @endif alt="{{ $product->name }}" loading="{{ $artLoading }}" fetchpriority="{{ $artFetchPriority }}" decoding="async">
@else
    <div class="product-art product-art--{{ $artSlug }} {{ $artModifier }}" role="img" aria-label="Illustration for {{ $product->name }}">
        <span class="product-art__tag">{{ $product->category?->name ?? 'Everyday find' }}</span>
        <svg class="product-art__icon" viewBox="0 0 96 96" aria-hidden="true">
            @if (str_contains($artCategory, 'electronic'))
                <path d="M20 52v-7a28 28 0 0 1 56 0v7"/>
                <rect x="17" y="48" width="16" height="25" rx="7"/>
                <rect x="63" y="48" width="16" height="25" rx="7"/>
                <path d="M72 72c-3 8-10 12-22 12h-7"/>
            @elseif (str_contains($artCategory, 'home'))
                <path d="M30 30h36l-5 18H35l-5-18Z"/>
                <path d="M40 48v21M56 48v21M34 70h28M28 77h40"/>
                <path d="M42 23c0-5 4-9 8-9s8 4 8 9"/>
            @elseif (str_contains($artCategory, 'bags'))
                <path d="M28 36h40l6 46H22l6-46Z"/>
                <path d="M37 36v-7a11 11 0 0 1 22 0v7M32 50h32v15H32z"/>
                <path d="M22 52h10M64 52h10"/>
            @elseif (str_contains($artCategory, 'sports'))
                <path d="M39 15h18v12l7 8v43a5 5 0 0 1-5 5H37a5 5 0 0 1-5-5V35l7-8V15Z"/>
                <path d="M39 25h18M32 47h32M40 15v-5h16v5"/>
            @else
                <path d="M19 25h25a8 8 0 0 1 8 8v45a8 8 0 0 0-8-8H19V25ZM77 25H52v53a8 8 0 0 1 8-8h17V25Z"/>
                <path d="M27 37h14M27 47h14M61 37h9M61 47h9"/>
            @endif
        </svg>
        <span class="product-art__caption">{{ $product->name }}</span>
    </div>
@endif
