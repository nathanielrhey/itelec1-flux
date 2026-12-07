@extends('layouts.app')
@section('title', 'User Accounts — fluxPetShop')
@section('content')
<div class="page-header"><div><h1 class="page-title">User Accounts</h1><p class="page-subtitle">Administrator-only account and role management.</p></div></div>
<div class="grid-2">
    <section class="card"><h2 class="card-title">Create User</h2>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="form-group"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Email</label><input name="email" type="email" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Password</label><input name="password" type="password" minlength="8" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Role</label><select name="role" class="form-control"><option>Staff</option><option>Admin</option></select></div>
            <button class="btn btn-primary" type="submit">Create User</button>
        </form>
    </section>
    <section class="card"><h2 class="card-title">Accounts</h2>
        @foreach($users as $user)
            <div style="padding:10px 0;border-bottom:1px solid var(--border);">
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf @method('PATCH')
                    <input name="name" value="{{ $user->name }}" class="form-control" required>
                    <input name="email" type="email" value="{{ $user->email }}" class="form-control" style="margin-top:8px;" required>
                    <select name="role" class="form-control" style="margin-top:8px;">
                        <option @selected($user->role==='Staff')>Staff</option>
                        <option @selected($user->role==='Admin')>Admin</option>
                    </select>
                    <input name="password" type="password" minlength="8" class="form-control" placeholder="New password (optional)" style="margin-top:8px;">
                    <button type="submit" class="btn btn-secondary btn-sm" style="margin-top:8px;">Update</button>
                </form>
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this account?');" style="margin-top:8px;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        @endforeach
    </section>
</div>
@endsection
