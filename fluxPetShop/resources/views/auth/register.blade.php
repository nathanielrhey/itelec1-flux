@extends('layouts.app')
@section('title', 'Register — fluxPetShop')
@section('content')
<div class="card" style="max-width:480px;margin:40px auto;">
    <h1 class="page-title">Create Customer Account</h1>
    <p class="page-subtitle">Create your account to shop and view your own orders.</p>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="form-group">
            <label for="name" class="form-label">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" class="form-control" minlength="8" required>
        </div>
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <button type="submit" class="btn btn-primary">Register</button>
    </form>
</div>
@endsection
