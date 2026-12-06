@extends('layouts.user')

@section('title', __('messages.profile'))
@section('page_title', __('messages.profile'))

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">

        {{-- Update Profile Info --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-3">
                <h5 class="mb-1 fw-bold">{{ __('messages.profile') }}</h5>
                <p class="text-muted small mb-0">Update your account's profile information and email address.</p>
            </div>
            <div class="card-body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Update Password --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-3">
                <h5 class="mb-1 fw-bold">{{ __('messages.password') }}</h5>
                <p class="text-muted small mb-0">Ensure your account is using a long, random password to stay secure.</p>
            </div>
            <div class="card-body">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- Delete Account --}}
        <div class="card border-0 shadow-sm mb-3 border-danger">
            <div class="card-header bg-white py-3">
                <h5 class="mb-1 fw-bold text-danger">{{ __('messages.delete') }}</h5>
                <p class="text-muted small mb-0">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
            </div>
            <div class="card-body">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</div>

@endsection