@extends('layouts.guest')

@section('title', __('messages.login'))
@section('subtitle', __('messages.login_subtitle'))

@section('content')

@if (session('status'))
    <div class="alert alert-success small">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">{{ __('messages.email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               required autofocus autocomplete="username"
               placeholder="{{ __('messages.email_placeholder') }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">{{ __('messages.password') }}</label>
        <input id="password" type="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               required autocomplete="current-password"
               placeholder="{{ __('messages.password_placeholder') }}">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="form-check">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label small">{{ __('messages.remember_me') }}</label>
        </div>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="small text-decoration-none">
                {{ __('messages.forgot_password') }}
            </a>
        @endif
    </div>

    <button type="submit" class="btn-primary-custom">
        <i class="bi bi-box-arrow-in-right me-1"></i> {{ __('messages.login_button') }}
    </button>
</form>

<div class="auth-footer">
    {{ __('messages.no_account') }} <a href="{{ route('register') }}">{{ __('messages.register_button') }}</a>
</div>

@endsection