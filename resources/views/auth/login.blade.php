@extends('layouts.auth')
@section('title', 'Login')
@section('subtitle', 'Sign in to your account')

@section('content')
<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
    </div>
    <div class="mb-4 form-check">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label" for="remember">Remember me</label>
    </div>
    <button type="submit" class="btn btn-primary w-100 fw-semibold">
        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
    </button>
</form>
<div class="text-center mt-3">
    <small class="text-muted">Don't have an account? <a href="{{ route('register') }}">Register</a></small>
</div>
<div class="mt-4 p-3 bg-light rounded" style="font-size:.8rem">
    <strong>Demo Credentials:</strong><br>
    Admin: admin@taskflow.com / Admin@1234<br>
    User:  alice@taskflow.com / password
</div>
@endsection
