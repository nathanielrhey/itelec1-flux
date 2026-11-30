@extends('layouts.app')

@section('title', 'Catalog — FLUX Pet Shop')

@section('content')
    <div class="page-header elderly-catalog-header">
        <div>
            <p class="elderly-catalog-eyebrow">Easy Shopping</p>
            <h1 class="page-title">Product Catalog</h1>
            <p class="page-subtitle">Choose a category or search for an item. Available stock is shown clearly.</p>
        </div>
        <div class="elderly-catalog-actions">
            <a href="{{ route('home') }}" class="btn btn-secondary">&#8592; Back to Home</a>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">View Orders</a>
            <a href="{{ route('orders.create') }}" class="btn btn-primary">Place an Order</a>
        </div>
    </div>

    <section class="card elderly-catalog-filter" aria-label="Catalog filters">
        <h2>Choose a Category</h2>
        <div class="filter-pills">
            <a
                href="{{ route('catalog', $search !== '' ? ['search' => $search] : []) }}"
                class="filter-pill {{ $selectedCategoryId === null ? 'active' : '' }}"
            >
                All Categories
            </a>
            @foreach ($allCategories as $cat)
                <a
                    href="{{ route('catalog', array_filter(['category' => $cat->id, 'search' => $search !== '' ? $search : null])) }}"
                    class="filter-pill {{ $selectedCategoryId === $cat->id ? 'active' : '' }}"
                >
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('catalog') }}" class="search-form">
            <label for="catalog-search" class="elderly-search-label">Search for an item</label>
            @if ($selectedCategoryId)
                <input type="hidden" name="category" value="{{ $selectedCategoryId }}">
            @endif
            <input
                id="catalog-search"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="For example: dog food"
                class="form-control"
            >
            <button type="submit" class="btn btn-primary elderly-search-button">Search</button>
            @if ($selectedCategoryId || $search !== '')
                <a href="{{ route('catalog') }}" class="btn btn-secondary elderly-search-button">Clear</a>
            @endif
        </form>
    </section>

    @forelse ($categories as $category)
        <section class="category-section elderly-category-section">
            <div class="category-header">
                <h2>{{ $category->name }}</h2>
                @if ($category->description)
                    <p>{{ $category->description }}</p>
                @endif
            </div>

            <div class="grid-3">
                @forelse ($category->products as $product)
                    <article class="card product-card elderly-product-card">
                        <div>
                            <div class="elderly-product-heading">
                                <h3 class="product-name">{{ $product->name }}</h3>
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
                            <a href="{{ route('orders.create', ['product_id' => $product->id]) }}" class="btn btn-primary elderly-product-button">
                                Choose Item
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="card">No products match this filter in {{ $category->name }}.</div>
                @endforelse
            </div>
        </section>
    @empty
        <div class="card">
            <p style="margin: 0;">
                @if ($search !== '' || $selectedCategoryId)
                    No products matched your current filter. <a href="{{ route('catalog') }}">View all products</a>.
                @else
                    No categories or products found. Run <code>php artisan db:seed</code> to load sample items.
                @endif
            </p>
        </div>
    @endforelse
@endsection

@push('styles')
<style>
    .elderly-catalog-header {
        align-items: center;
    }

    .elderly-catalog-header .page-title {
        font-size: clamp(1.75rem, 5vw, 2.25rem);
    }

    .elderly-catalog-header .page-subtitle {
        font-size: 1.08rem;
        line-height: 1.55;
    }

    .elderly-catalog-eyebrow {
        margin: 0 0 4px;
        color: var(--primary-dark);
        font-size: 1rem;
        font-weight: 800;
    }

    .elderly-catalog-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .elderly-catalog-actions .btn {
        min-height: 52px;
        font-size: 1.02rem;
    }

    .elderly-catalog-filter {
        display: block;
        margin-bottom: 28px;
        padding: 24px;
        border-width: 2px;
        border-radius: 16px;
    }

    .elderly-catalog-filter h2 {
        margin: 0 0 14px;
        font-size: 1.35rem;
    }

    .elderly-catalog-filter .filter-pills {
        margin-bottom: 18px;
    }

    .elderly-catalog-filter .filter-pill {
        min-height: 48px;
        display: inline-flex;
        align-items: center;
        padding: 10px 16px;
        border-width: 2px;
        font-size: 1rem;
    }

    .elderly-catalog-filter .search-form {
        display: grid;
        grid-template-columns: minmax(220px, 1fr) auto auto;
        align-items: end;
        gap: 10px;
    }

    .elderly-search-label {
        grid-column: 1 / -1;
        margin-bottom: -2px;
        font-size: 1.02rem;
        font-weight: 800;
    }

    .elderly-catalog-filter .form-control {
        min-height: 58px;
        border-width: 2px;
        font-size: 1.08rem;
    }

    .elderly-search-button {
        min-height: 58px;
        min-width: 110px;
        font-size: 1.02rem;
    }

    .elderly-category-section {
        margin-bottom: 34px;
    }

    .elderly-category-section .category-header {
        margin-bottom: 16px;
        padding: 12px 16px;
        border-left: 6px solid var(--primary);
        background: var(--surface);
        border-radius: 8px;
    }

    .elderly-category-section .category-header h2 {
        font-size: 1.55rem;
    }

    .elderly-category-section .category-header p {
        font-size: 1.02rem;
        line-height: 1.5;
    }

    .elderly-product-card {
        min-height: 220px;
        padding: 24px;
        border-width: 2px;
        border-radius: 16px;
    }

    .elderly-product-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
    }

    .elderly-product-heading .product-name {
        margin: 0;
        font-size: 1.28rem;
        line-height: 1.35;
    }

    .elderly-product-card .badge {
        min-height: 34px;
        padding-inline: 12px;
        font-size: 0.92rem;
        white-space: nowrap;
    }

    .elderly-product-card .product-desc {
        font-size: 1.02rem;
        line-height: 1.55;
    }

    .elderly-product-card .price {
        font-size: 1.35rem;
    }

    .elderly-product-button {
        min-height: 52px;
        min-width: 126px;
        font-size: 1.02rem;
    }

    @media (max-width: 900px) {
        .elderly-catalog-filter .search-form {
            grid-template-columns: 1fr auto;
        }

        .elderly-catalog-filter .form-control {
            grid-column: 1;
        }

        .elderly-search-button {
            grid-column: auto;
        }
    }

    @media (max-width: 640px) {
        .elderly-catalog-header {
            align-items: flex-start;
        }

        .elderly-catalog-actions {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr;
        }

        .elderly-catalog-actions .btn {
            width: 100%;
        }

        .elderly-catalog-filter {
            padding: 20px 16px;
        }

        .elderly-catalog-filter .filter-pills {
            flex-direction: column;
        }

        .elderly-catalog-filter .filter-pill {
            width: 100%;
            justify-content: center;
        }

        .elderly-catalog-filter .search-form {
            display: grid;
            grid-template-columns: 1fr;
        }

        .elderly-search-label,
        .elderly-catalog-filter .form-control,
        .elderly-search-button {
            grid-column: 1;
            width: 100%;
        }

        .elderly-product-card {
            min-height: 0;
            padding: 20px 16px;
        }

        .elderly-product-heading {
            flex-direction: column;
        }

        .elderly-product-button {
            width: 100%;
        }
    }
</style>
@endpush
