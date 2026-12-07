@extends('layouts.app')

@section('title', 'Admin Login — fluxPetShop')

@section('content')
    <div class="card" style="max-width: 480px; margin: 40px auto;">
        <h1 class="page-title">Admin Login</h1>
        <p class="page-subtitle">Sign in to manage products, orders, and inventory.</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    autocomplete="current-password"
                    required
                >
            </div>
            <label style="display: block; margin-bottom: 16px;">
                <input type="checkbox" name="remember" value="1"> Remember me
            </label>
            <button type="submit" class="btn btn-primary">Sign In</button>
            <a href="{{ route('home') }}" class="btn btn-secondary">Back to Store</a>
        </form>
    </div>
@endsection
