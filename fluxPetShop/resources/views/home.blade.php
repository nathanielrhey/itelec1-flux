@extends('layouts.app')

@section('title', 'Home — FLUX Pet Shop')

@section('content')
    <section class="landing-hero elderly-home-hero">
        <div>
            <span class="landing-eyebrow">Welcome to FLUX Pet Shop</span>
            <h1 class="landing-title">Everything Your Pet Needs, Made Easy</h1>
            <p class="landing-copy">
                Find food, grooming supplies, and helpful accessories for dogs and cats. Clear choices and easy ordering help make shopping simple.
            </p>
            <div class="landing-actions">
                <a href="{{ route('catalog') }}" class="btn btn-primary elderly-main-button">Browse Catalog</a>
                <a href="{{ route('orders.create') }}" class="btn btn-secondary elderly-main-button">Place an Order</a>
                @if (session('last_order_id') && session('last_order_reference'))
                    <a href="{{ route('orders.show', session('last_order_id')) }}" class="btn btn-secondary">
                        Track {{ session('last_order_reference') }}
                    </a>
                @endif
            </div>
        </div>

        <div class="landing-logo-box">
            <img src="{{ asset('images/flux-logo.png') }}" alt="FLUX Pet Shop Logo" class="landing-logo-img">
        </div>
    </section>

    <section class="stats-grid elderly-stats-grid" aria-label="Shop information">
        <div class="stat-card elderly-stat-card">
            <div class="stat-value">{{ $stats['categories'] }}</div>
            <div class="stat-label">Supply Categories</div>
        </div>
        <div class="stat-card elderly-stat-card">
            <div class="stat-value">{{ $stats['products'] }}</div>
            <div class="stat-label">Pet Items Available</div>
        </div>
        <div class="stat-card elderly-stat-card">
            <div class="stat-value">{{ $stats['in_stock_units'] }}</div>
            <div class="stat-label">Items in Stock</div>
        </div>
        <div class="stat-card elderly-stat-card">
            <div class="stat-value">{{ $stats['orders'] }}</div>
            <div class="stat-label">Orders Completed</div>
        </div>
    </section>

    <section class="elderly-home-section">
        <div class="page-header elderly-section-header">
            <div>
                <h2 class="elderly-section-title">Shop by Category</h2>
                <p class="page-subtitle">Select the kind of item you are looking for.</p>
            </div>
            <a href="{{ route('catalog') }}" class="btn btn-secondary elderly-section-button">View All Items</a>
        </div>

        <div class="grid-3">
            @forelse ($categories as $category)
                <article class="card product-card elderly-category-card">
                    <div>
                        <div class="elderly-card-heading-row">
                            <h3 class="product-name">{{ $category->name }}</h3>
                            <span class="badge badge-info">{{ $category->products_count }} {{ $category->products_count === 1 ? 'item' : 'items' }}</span>
                        </div>
                        <p class="product-desc">{{ $category->description ?? 'Explore available pet supplies.' }}</p>
                    </div>
                    <div class="product-meta">
                        <span class="form-hint">Ready to browse</span>
                        <a href="{{ route('catalog', ['category' => $category->id]) }}" class="btn btn-primary elderly-card-button">
                            Browse This
                        </a>
                    </div>
                </article>
            @empty
                <div class="card">No categories available yet.</div>
            @endforelse
        </div>
    </section>

    <section class="elderly-home-section">
        <div class="page-header elderly-section-header">
            <div>
                <h2 class="elderly-section-title">Popular Pet Supplies</h2>
                <p class="page-subtitle">These items are available to order now.</p>
            </div>
            <a href="{{ route('catalog') }}" class="btn btn-secondary elderly-section-button">See Every Item</a>
        </div>

        <div class="grid-3">
            @forelse ($featuredProducts as $product)
                <article class="card product-card elderly-feature-card">
                    <div>
                        <div class="elderly-card-heading-row elderly-feature-heading">
                            <div>
                                <div class="elderly-product-category">{{ $product->category->name ?? 'Pet Supply' }}</div>
                                <h3 class="product-name">{{ $product->name }}</h3>
                            </div>
                            @if ($product->stock <= 0)
                                <span class="badge badge-danger">Out of stock</span>
                            @elseif ($product->stock <= 5)
                                <span class="badge badge-warning">{{ $product->stock }} left</span>
                            @else
                                <span class="badge badge-success">{{ $product->stock }} in stock</span>
                            @endif
                        </div>
                        <p class="product-desc">{{ $product->description }}</p>
                    </div>
                    <div class="product-meta">
                        <span class="price">&#8369;{{ number_format((float) $product->price, 2) }}</span>
                        <a href="{{ route('orders.create', ['product_id' => $product->id]) }}" class="btn btn-primary elderly-card-button">
                            Choose Item
                        </a>
                    </div>
                </article>
            @empty
                <div class="card">No products seeded yet.</div>
            @endforelse
        </div>
    </section>

    <section class="card elderly-how-card">
        <h2 class="elderly-section-title">How to Place an Order</h2>
        <div class="grid-3">
            <div class="elderly-how-step">
                <span class="elderly-how-number">1</span>
                <strong>Browse the Catalog</strong>
                <p>Choose a category or search for the item you need.</p>
            </div>
            <div class="elderly-how-step">
                <span class="elderly-how-number">2</span>
                <strong>Review Your Choice</strong>
                <p>Check the item, quantity, and total amount before continuing.</p>
            </div>
            <div class="elderly-how-step">
                <span class="elderly-how-number">3</span>
                <strong>Place the Order</strong>
                <p>Use your name and submit. You can check the order status later.</p>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
    .elderly-home-hero {
        padding: 34px;
    }

    .elderly-home-hero .landing-title {
        max-width: 720px;
        font-size: clamp(2rem, 5vw, 2.75rem);
    }

    .elderly-home-hero .landing-copy {
        font-size: 1.16rem;
        line-height: 1.65;
    }

    .elderly-main-button,
    .elderly-section-button,
    .elderly-card-button {
        min-height: 54px;
        font-size: 1.05rem;
    }

    .elderly-stats-grid {
        gap: 18px;
    }

    .elderly-stat-card {
        min-height: 130px;
        padding: 22px;
        border-width: 2px;
        text-align: center;
    }

    .elderly-stat-card .stat-value {
        font-size: 2rem;
    }

    .elderly-stat-card .stat-label {
        font-size: 1.02rem;
        line-height: 1.35;
    }

    .elderly-home-section {
        margin-bottom: 32px;
    }

    .elderly-section-header {
        align-items: center;
        margin-bottom: 16px;
    }

    .elderly-section-title {
        margin: 0;
        font-size: 1.65rem;
        line-height: 1.3;
    }

    .elderly-section-header .page-subtitle {
        font-size: 1.05rem;
    }

    .elderly-category-card,
    .elderly-feature-card,
    .elderly-how-card {
        border-width: 2px;
        border-radius: 16px;
    }

    .elderly-category-card,
    .elderly-feature-card {
        min-height: 210px;
        padding: 24px;
    }

    .elderly-card-heading-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 10px;
    }

    .elderly-card-heading-row .product-name {
        margin: 0;
        font-size: 1.28rem;
    }

    .elderly-category-card .product-desc,
    .elderly-feature-card .product-desc {
        font-size: 1.02rem;
        line-height: 1.55;
    }

    .elderly-category-card .badge,
    .elderly-feature-card .badge {
        min-height: 32px;
        padding-inline: 12px;
        font-size: 0.92rem;
    }

    .elderly-category-card .product-meta,
    .elderly-feature-card .product-meta {
        gap: 12px;
    }

    .elderly-category-card .form-hint {
        margin: 0;
        font-size: 0.96rem;
    }

    .elderly-feature-heading {
        margin-bottom: 12px;
    }

    .elderly-product-category {
        margin-bottom: 4px;
        color: var(--muted);
        font-size: 1rem;
        font-weight: 700;
    }

    .elderly-feature-card .price {
        font-size: 1.35rem;
    }

    .elderly-how-card {
        padding: 26px;
    }

    .elderly-how-card .elderly-section-title {
        margin-bottom: 20px;
    }

    .elderly-how-step {
        position: relative;
        padding: 18px 16px 18px 70px;
        border: 2px solid var(--border);
        border-radius: 12px;
        background: #fbfdfc;
        min-height: 150px;
    }

    .elderly-how-step strong {
        display: block;
        margin-bottom: 6px;
        font-size: 1.12rem;
    }

    .elderly-how-step p {
        margin: 0;
        color: var(--muted);
        font-size: 1rem;
        line-height: 1.5;
    }

    .elderly-how-number {
        position: absolute;
        left: 16px;
        top: 18px;
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border-radius: 50%;
        background: var(--primary);
        color: #fff;
        font-size: 1.15rem;
        font-weight: 800;
    }

    @media (max-width: 900px) {
        .elderly-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .elderly-home-hero {
            padding: 22px 16px;
        }

        .elderly-home-hero .landing-title {
            font-size: 1.75rem;
        }

        .elderly-home-hero .landing-copy {
            font-size: 1.05rem;
        }

        .elderly-main-button,
        .elderly-section-button,
        .elderly-card-button {
            width: 100%;
            min-height: 56px;
        }

        .elderly-section-header {
            align-items: flex-start;
        }

        .elderly-section-title {
            font-size: 1.45rem;
        }

        .elderly-category-card,
        .elderly-feature-card,
        .elderly-how-card {
            padding: 20px 16px;
        }

        .elderly-how-step {
            padding: 14px 14px 14px 62px;
            min-height: 118px;
        }

        .elderly-how-number {
            left: 12px;
            top: 14px;
        }
    }
</style>
@endpush
