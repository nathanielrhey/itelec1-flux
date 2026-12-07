@extends('layouts.app')

@section('title', 'Place Order — fluxPetShop')

@section('content')
    <div class="page-header elderly-page-header">
        <div>
            <p class="elderly-eyebrow">Easy Order</p>
            <h1 class="page-title">How Would You Like to Order?</h1>
            <p class="page-subtitle">Complete the three simple steps below. You can review everything before submitting.</p>
        </div>
        <a href="{{ route('catalog') }}" class="btn btn-secondary elderly-back-button">
            <span aria-hidden="true">&#8592;</span> Back to Catalog
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Please check the following before continuing:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="elderly-order-layout">
        <section class="card elderly-order-form" aria-labelledby="order-form-heading">
            <div class="elderly-card-heading">
                <span class="elderly-step-number" aria-hidden="true">1</span>
                <h2 class="card-title" id="order-form-heading">Tell Us Your Name</h2>
            </div>

            <form method="POST" action="{{ route('orders.store') }}" novalidate>
                @csrf

                <div class="elderly-form-group">
                    <label for="customer_name" class="elderly-form-label">Your Name <span class="required-star" aria-hidden="true">*</span></label>
                    <input
                        type="text"
                        id="customer_name"
                        name="customer_name"
                        value="{{ old('customer_name', session('visitor_name', auth()->user()?->name)) }}"
                        placeholder="e.g. Angela Santos"
                        autocomplete="name"
                        required
                        class="form-control @error('customer_name') is-invalid @enderror"
                    >
                    @error('customer_name')
                        <div class="field-error">{{ $message }}</div>
                    @elseif (session('visitor_name') && ! old('customer_name'))
                        <div class="form-hint">We filled in your name for you.</div>
                    @enderror
                </div>

                <div class="elderly-form-group">
                    <label for="phone" class="elderly-form-label">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="e.g. 09171234567" class="form-control">
                </div>

                <div class="elderly-form-group">
                    <label for="email" class="elderly-form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', auth()->user()?->email) }}" placeholder="you@example.com" class="form-control">
                </div>

                <div class="elderly-section-divider">
                    <span class="elderly-step-number" aria-hidden="true">2</span>
                    <h3>Choose a Pet Item</h3>
                </div>

                <div class="elderly-form-group">
                    <label for="product_id" class="elderly-form-label">Pet Item <span class="required-star" aria-hidden="true">*</span></label>
                    @php
                        $currentProductId = (string) old('product_id', $selectedProductId ?? '');
                    @endphp
                    <select
                        id="product_id"
                        name="product_id"
                        required
                        class="form-control @error('product_id') is-invalid @enderror"
                    >
                        <option value="">-- Please choose an item --</option>
                        @foreach ($categories as $category)
                            <optgroup label="{{ $category->name }}">
                                @foreach ($category->products as $product)
                                    <option
                                        value="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-category="{{ $category->name }}"
                                        data-price="{{ number_format((float) $product->price, 2, '.', '') }}"
                                        data-stock="{{ $product->stock }}"
                                        @selected($currentProductId === (string) $product->id)
                                    >
                                        {{ $product->name }} — &#8369;{{ number_format((float) $product->price, 2) }} ({{ $product->stock }} in stock)
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('product_id')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="elderly-section-divider">
                    <span class="elderly-step-number" aria-hidden="true">3</span>
                    <h3>How Many?</h3>
                </div>

                <div class="elderly-form-group">
                    <label for="quantity" class="elderly-form-label">Quantity <span class="required-star" aria-hidden="true">*</span></label>
                    <div class="elderly-quantity">
                        <button type="button" class="elderly-quantity-button" id="decrease-quantity" aria-label="Decrease quantity">−</button>
                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            value="{{ old('quantity', 1) }}"
                            min="1"
                            inputmode="numeric"
                            required
                            aria-describedby="quantity-help"
                            class="form-control @error('quantity') is-invalid @enderror"
                        >
                        <button type="button" class="elderly-quantity-button" id="increase-quantity" aria-label="Increase quantity">+</button>
                    </div>
                    @error('quantity')
                        <div class="field-error">{{ $message }}</div>
                    @else
                        <div class="form-hint" id="quantity-help">Choose 1 or more, depending on the available stock.</div>
                    @enderror
                </div>

                <div class="elderly-form-actions">
                    <button type="submit" class="btn btn-primary elderly-submit">Place My Order</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary elderly-view-orders">View My Orders</a>
                </div>
            </form>
        </section>

        <aside class="card elderly-order-summary" aria-labelledby="summary-heading">
            <h2 class="card-title" id="summary-heading">Your Order at a Glance</h2>
            <dl class="dl-grid" id="order-preview">
                <dt>Product</dt>
                <dd id="preview-name">Not chosen yet</dd>

                <dt>Category</dt>
                <dd id="preview-category">—</dd>

                <dt>Unit Price</dt>
                <dd id="preview-price">&#8369;0.00</dd>

                <dt>Available</dt>
                <dd id="preview-stock">Please choose first</dd>

                <dt class="elderly-total-label">Total Amount</dt>
                <dd id="preview-total" class="elderly-total">&#8369;0.00</dd>
            </dl>

            <div class="elderly-help-box">
                <strong>Need to make a change?</strong>
                <span>You can edit the item or quantity before placing your order.</span>
            </div>
        </aside>
    </div>
@endsection

@push('styles')
<style>
    .elderly-page-header {
        align-items: center;
    }

    .elderly-eyebrow {
        margin: 0 0 4px;
        color: var(--primary-dark);
        font-size: 1rem;
        font-weight: 800;
    }

    .elderly-page-header .page-title {
        font-size: clamp(1.75rem, 5vw, 2.25rem);
    }

    .elderly-page-header .page-subtitle {
        max-width: 680px;
        font-size: 1.08rem;
        line-height: 1.55;
    }

    .elderly-back-button {
        min-height: 52px;
        padding-inline: 20px;
        font-size: 1.05rem;
    }

    .elderly-order-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(300px, 0.85fr);
        gap: 24px;
        align-items: start;
    }

    .elderly-order-form,
    .elderly-order-summary {
        padding: 28px;
        border-width: 2px;
        border-radius: 16px;
    }

    .elderly-card-heading,
    .elderly-section-divider {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .elderly-card-heading {
        margin-bottom: 20px;
    }

    .elderly-card-heading .card-title,
    .elderly-section-divider h3 {
        margin: 0;
        font-size: 1.28rem;
        line-height: 1.3;
    }

    .elderly-section-divider {
        margin: 22px 0 12px;
        padding-top: 20px;
        border-top: 2px solid var(--border);
    }

    .elderly-step-number {
        display: inline-grid;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        place-items: center;
        border-radius: 50%;
        background: var(--primary);
        color: #fff;
        font-size: 1.2rem;
        font-weight: 800;
    }

    .elderly-form-group {
        margin-bottom: 18px;
    }

    .elderly-form-label {
        display: block;
        margin-bottom: 8px;
        color: var(--text);
        font-size: 1.08rem;
        font-weight: 800;
    }

    .elderly-order-layout .form-control {
        min-height: 58px;
        padding: 12px 14px;
        border-width: 2px;
        border-radius: 10px;
        font-size: 1.08rem;
    }

    .elderly-order-layout .form-hint,
    .elderly-order-layout .field-error {
        font-size: 1rem;
        line-height: 1.45;
    }

    .elderly-quantity {
        display: grid;
        grid-template-columns: 58px minmax(90px, 150px) 58px;
        align-items: stretch;
        gap: 10px;
    }

    .elderly-quantity .form-control {
        text-align: center;
        font-size: 1.25rem;
        font-weight: 800;
    }

    .elderly-quantity-button {
        min-height: 58px;
        border: 2px solid var(--primary);
        border-radius: 10px;
        background: var(--primary-soft);
        color: var(--primary-dark);
        font-size: 2rem;
        line-height: 1;
        font-weight: 700;
        cursor: pointer;
    }

    .elderly-quantity-button:hover,
    .elderly-quantity-button:focus-visible {
        background: var(--primary);
        color: #fff;
        outline: 4px solid rgba(15, 118, 110, 0.18);
    }

    .elderly-form-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 24px;
    }

    .elderly-submit,
    .elderly-view-orders {
        min-height: 58px;
        font-size: 1.08rem;
    }

    .elderly-submit {
        font-weight: 800;
    }

    .elderly-order-summary {
        position: sticky;
        top: 116px;
        background: #f8fcfb;
    }

    .elderly-order-summary .card-title {
        margin-bottom: 18px;
        font-size: 1.35rem;
    }

    .elderly-order-summary .dl-grid {
        grid-template-columns: 1fr;
        gap: 4px;
        font-size: 1.08rem;
    }

    .elderly-order-summary .dl-grid dt {
        margin-top: 10px;
        color: var(--muted);
        font-size: 0.95rem;
    }

    .elderly-order-summary .dl-grid dd {
        min-height: 30px;
        font-size: 1.12rem;
    }

    .elderly-order-summary .elderly-total-label {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 2px solid var(--border);
        color: var(--text) !important;
        font-size: 1.08rem !important;
        font-weight: 800;
    }

    .elderly-order-summary .elderly-total {
        color: var(--primary-dark);
        font-size: 1.75rem !important;
        font-weight: 900;
    }

    .elderly-help-box {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-top: 18px;
        padding: 16px;
        border: 2px solid #cce5df;
        border-radius: 12px;
        background: var(--primary-soft);
        color: var(--primary-dark);
        font-size: 1rem;
        line-height: 1.45;
    }

    @media (max-width: 900px) {
        .elderly-order-layout {
            grid-template-columns: 1fr;
        }

        .elderly-order-summary {
            position: static;
        }
    }

    @media (max-width: 640px) {
        .elderly-order-form,
        .elderly-order-summary {
            padding: 20px 16px;
        }

        .elderly-page-header .page-title {
            font-size: 1.65rem;
        }

        .elderly-page-header .page-subtitle {
            font-size: 1.02rem;
        }

        .elderly-form-actions {
            grid-template-columns: 1fr;
        }

        .elderly-quantity {
            grid-template-columns: 56px minmax(80px, 1fr) 56px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        * {
            scroll-behavior: auto !important;
            transition: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        const productSelect = document.getElementById('product_id');
        const quantityInput = document.getElementById('quantity');
        const decreaseButton = document.getElementById('decrease-quantity');
        const increaseButton = document.getElementById('increase-quantity');
        const previewName = document.getElementById('preview-name');
        const previewCategory = document.getElementById('preview-category');
        const previewPrice = document.getElementById('preview-price');
        const previewStock = document.getElementById('preview-stock');
        const previewTotal = document.getElementById('preview-total');

        function setQuantity(nextValue) {
            const option = productSelect.options[productSelect.selectedIndex];
            const stock = option && option.value ? parseInt(option.dataset.stock || '0', 10) : 999;
            const quantity = Math.max(1, Math.min(stock, parseInt(nextValue || '1', 10) || 1));
            quantityInput.value = quantity;
            updatePreview();
        }

        function formatCurrency(value) {
            return '\u20B1' + Number(value).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function updatePreview() {
            const option = productSelect.options[productSelect.selectedIndex];
            const qty = Math.max(0, parseInt(quantityInput.value || '0', 10) || 0);

            if (!option || !option.value) {
                previewName.textContent = 'Not chosen yet';
                previewCategory.textContent = '\u2014';
                previewPrice.textContent = formatCurrency(0);
                previewStock.textContent = 'Please choose first';
                previewTotal.textContent = formatCurrency(0);
                return;
            }

            const price = parseFloat(option.dataset.price || '0');
            const stock = parseInt(option.dataset.stock || '0', 10);

            previewName.textContent = option.dataset.name || option.textContent;
            previewCategory.textContent = option.dataset.category || '\u2014';
            previewPrice.textContent = formatCurrency(price);
            previewStock.textContent = stock === 1 ? '1 item available' : stock + ' items available';
            previewTotal.textContent = formatCurrency(price * qty);
        }

        decreaseButton.addEventListener('click', function () {
            setQuantity((parseInt(quantityInput.value || '1', 10) || 1) - 1);
        });

        increaseButton.addEventListener('click', function () {
            setQuantity((parseInt(quantityInput.value || '1', 10) || 1) + 1);
        });

        productSelect.addEventListener('change', updatePreview);
        quantityInput.addEventListener('input', updatePreview);
        updatePreview();
    })();
</script>
@endpush
