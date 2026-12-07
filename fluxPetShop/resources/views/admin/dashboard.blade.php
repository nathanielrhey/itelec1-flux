@extends('layouts.app')

@section('title', 'Admin Dashboard — fluxPetShop')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Admin Dashboard</h1>
            <p class="page-subtitle">Sales summary and inventory alerts.</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Manage Products</a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Manage Orders</a>
        </div>
    </div>

    <div class="grid-2">
        <section class="card">
            <h2 class="card-title">Sales Today</h2>
            <strong style="font-size: 2rem;">&#8369;{{ number_format($salesToday, 2) }}</strong>
        </section>
        <section class="card">
            <h2 class="card-title">Sales This Month</h2>
            <strong style="font-size: 2rem;">&#8369;{{ number_format($salesMonth, 2) }}</strong>
        </section>
        <section class="card">
            <h2 class="card-title">Total Orders</h2>
            <strong style="font-size: 2rem;">{{ $orderCount }}</strong>
        </section>
        <section class="card">
            <h2 class="card-title">Products</h2>
            <strong style="font-size: 2rem;">{{ $productCount }}</strong>
        </section>
    </div>

    <div class="grid-2" style="margin-top: 20px;">
        <section class="card">
            <h2 class="card-title">Low Stock Alerts</h2>
            <p class="page-subtitle">Items with {{ $lowStockThreshold }} or fewer units remaining.</p>
            @forelse ($lowStock as $product)
                <div style="display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--border);">
                    <span>
                        <strong>{{ $product->name }}</strong>
                        <small style="display: block; color: var(--muted);">{{ $product->category->name }}</small>
                    </span>
                    <span class="badge badge-danger">{{ $product->stock }} left</span>
                </div>
            @empty
                <p>No products are at or below the low-stock threshold.</p>
            @endforelse
        </section>

        <section class="card">
            <h2 class="card-title">Best-Selling Products</h2>
            @forelse ($bestSelling as $product)
                <div style="display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--border);">
                    <span>{{ $product->name }}</span>
                    <strong>{{ $product->orders_sum_quantity }} sold</strong>
                </div>
            @empty
                <p>No sales have been recorded yet.</p>
            @endforelse
        </section>
    </div>
@endsection
