@extends('layouts.app')
@section('title', 'Login — fluxPetShop')
@section('content')
<div class="card" style="max-width:480px;margin:40px auto;">
    <h1 class="page-title">Account Login</h1>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" class="form-control" required>
        </div>
        <label><input type="checkbox" name="remember" value="1"> Remember me</label>
        @if ($errors->any())
            <div class="alert alert-danger" style="margin-top:12px;">{{ $errors->first() }}</div>
        @endif
        <div style="display:flex;gap:10px;margin-top:16px;">
            <button type="submit" class="btn btn-primary">Login</button>
            <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
        </div>
    </form>
</div>
@endsection
