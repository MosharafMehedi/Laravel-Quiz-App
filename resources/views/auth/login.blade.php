@extends('layouts.guest')

@section('title', 'Login')
@section('subtitle', 'আপনার অ্যাকাউন্টে লগইন করুন')

@section('content')

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">ইমেইল</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autofocus autocomplete="username"
                   placeholder="you@example.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label for="password" class="form-label">পাসওয়ার্ড</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required autocomplete="current-password"
                   placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Remember --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label for="remember" class="form-check-label small">মনে রাখুন</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-decoration-none">
                    পাসওয়ার্ড ভুলে গেছেন?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-primary-custom">
            <i class="bi bi-box-arrow-in-right me-1"></i> লগইন করুন
        </button>
    </form>

    <div class="auth-footer">
        অ্যাকাউন্ট নেই? <a href="{{ route('register') }}">রেজিস্টার করুন</a>
    </div>

@endsection