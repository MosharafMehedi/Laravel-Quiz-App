@extends('layouts.guest')

@section('title', 'Register')
@section('subtitle', 'নতুন অ্যাকাউন্ট তৈরি করুন')

@section('content')

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Name --}}
        <div class="mb-3">
            <label for="name" class="form-label">নাম</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   required autofocus autocomplete="name"
                   placeholder="আপনার নাম">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">ইমেইল</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autocomplete="username"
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
                   required autocomplete="new-password"
                   placeholder="কমপক্ষে ৮ অক্ষর">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">পাসওয়ার্ড নিশ্চিত করুন</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control"
                   required autocomplete="new-password"
                   placeholder="আবার লিখুন">
        </div>

        <button type="submit" class="btn-primary-custom">
            <i class="bi bi-person-plus me-1"></i> রেজিস্টার করুন
        </button>
    </form>

    <div class="auth-footer">
        আগে থেকেই অ্যাকাউন্ট আছে? <a href="{{ route('login') }}">লগইন করুন</a>
    </div>

@endsection