@extends('layouts.guest')

@section('title', __('messages.register'))
@section('subtitle', __('messages.register_subtitle'))

@section('content')

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">{{ __('messages.name') }}</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}"
               class="form-control @error('name') is-invalid @enderror"
               required autofocus autocomplete="name"
               placeholder="{{ __('messages.name_placeholder') }}">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">{{ __('messages.email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               required autocomplete="username"
               placeholder="{{ __('messages.email_placeholder') }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">{{ __('messages.password') }}</label>
        <input id="password" type="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               required autocomplete="new-password"
               placeholder="{{ __('messages.password_placeholder') }}">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">{{ __('messages.confirm_password') }}</label>
        <input id="password_confirmation" type="password" name="password_confirmation"
               class="form-control"
               required autocomplete="new-password"
               placeholder="{{ __('messages.confirm_password_placeholder') }}">
    </div>

    <button type="submit" class="btn-primary-custom">
        <i class="bi bi-person-plus me-1"></i> {{ __('messages.register_button') }}
    </button>
</form>

<div class="auth-footer">
    {{ __('messages.have_account') }} <a href="{{ route('login') }}">{{ __('messages.login_button') }}</a>
</div>

@endsection