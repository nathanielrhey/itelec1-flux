@extends('layouts.app')
@section('title', 'Customer Detail — fluxPetShop')
@section('content')
<div class="page-header"><div><h1 class="page-title">{{ $customer->full_name }}</h1><p class="page-subtitle">{{ $customer->phone ?: 'No phone' }} · {{ $customer->email ?: 'No email' }}</p></div><a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Back to Customers</a></div>
<section class="card">
    <h2 class="card-title">Purchase History</h2>
    @forelse($customer->orders as $order)
        <div style="padding:12px 0;border-bottom:1px solid var(--border);">
            <strong>{{ $order->reference_number }}</strong> — &#8369;{{ number_format((float)$order->total_price,2) }} — {{ $order->status }}
            <div style="margin-top:6px;">
                @foreach($order->items as $item)
                    <span>{{ $item->product->name ?? 'Deleted product' }} × {{ $item->quantity }}</span>
                @endforeach
            </div>
        </div>
    @empty
        <p>No purchase history yet.</p>
    @endforelse
</section>
@endsection
