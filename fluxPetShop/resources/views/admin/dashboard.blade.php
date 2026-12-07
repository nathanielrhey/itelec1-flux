@extends('layouts.app')
@section('title', 'Admin Dashboard — fluxPetShop')
@section('content')
<div class="page-header">
    <div><h1 class="page-title">Admin Dashboard</h1><p class="page-subtitle">Sales, inventory, and business summary.</p></div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Categories</a>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Customers</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Orders</a>
        @if(strtolower(auth()->user()->role) === 'admin')
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Users</a>
        @endif
    </div>
</div>
<div class="grid-2">
    <section class="card"><h2>Sales Today</h2><strong style="font-size:2rem;">&#8369;{{ number_format($salesToday, 2) }}</strong></section>
    <section class="card"><h2>Sales This Month</h2><strong style="font-size:2rem;">&#8369;{{ number_format($salesMonth, 2) }}</strong></section>
</div>
<div class="grid-2" style="margin-top:20px;">
    <section class="card"><h2 class="card-title">Low Stock Alerts</h2>
        @forelse($lowStock as $product)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span>{{ $product->name }}</span><span class="badge badge-danger">{{ $product->stock }} left</span>
            </div>
        @empty
            <p>No items are below their reorder level.</p>
        @endforelse
    </section>
    <section class="card"><h2 class="card-title">Best-Selling Products</h2>
        @forelse($bestSelling as $product)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span>{{ $product->name }}</span><strong>{{ $product->order_items_sum_quantity ?? 0 }} sold</strong>
            </div>
        @empty
            <p>No sales recorded yet.</p>
        @endforelse
    </section>
</div>
<div class="grid-2" style="margin-top:20px;">
    <section class="card"><strong>{{ $orderCount }}</strong> total orders</section>
    <section class="card"><strong>{{ $customerCount }}</strong> customers · <strong>{{ $categoryCount }}</strong> categories</section>
</div>
@endsection
