@extends('layouts.app')
@section('title', 'Customers — fluxPetShop')
@section('content')
<div class="page-header"><div><h1 class="page-title">Customers</h1><p class="page-subtitle">Search customers and view purchase history.</p></div></div>
<section class="card">
    <form method="GET" action="{{ route('admin.customers.index') }}" style="display:flex;gap:10px;margin-bottom:16px;">
        <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search name, phone, or email">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Orders</th><th></th></tr></thead><tbody>
    @foreach($customers as $customer)
        <tr><td>{{ $customer->full_name }}</td><td>{{ $customer->phone ?: '—' }}</td><td>{{ $customer->email ?: '—' }}</td><td>{{ $customer->orders_count }}</td><td><a class="btn btn-secondary btn-sm" href="{{ route('admin.customers.show', $customer) }}">View History</a></td></tr>
    @endforeach
    </tbody></table></div>
    {{ $customers->links() }}
</section>
@endsection
