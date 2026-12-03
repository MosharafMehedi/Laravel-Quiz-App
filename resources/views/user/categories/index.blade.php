@extends('layouts.user')

@section('title', __('messages.categories'))
@section('page_title', __('messages.categories'))

@section('content')

<div class="mb-4">
    <h2 class="h3 fw-bold mb-1">{{ __('messages.categories') }}</h2>
    <p class="text-muted">{{ __('messages.categories_subtitle') }}</p>
</div>

<div class="row g-3">
    @forelse($categories as $cat)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('user.categories.show', $cat) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 category-card">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="display-5">{{ $cat->icon ?? '📚' }}</div>
                            <span class="badge bg-primary-subtle text-primary-emphasis">
                                {{ __('messages.levels_unlocked_count', ['count' => $unlockedCounts[$cat->id] ?? 0, 'total' => $cat->levels()->count()]) }}
                            </span>
                        </div>
                        <h5 class="fw-bold mb-1">{{ $cat->localizedName() }}</h5>
                        <p class="text-muted small mb-3">
                            {{ $cat->localizedDescription() ?: __('messages.no_data') }}
                        </p>
                        <div class="d-flex align-items-center text-primary fw-semibold small">
                            {{ __('messages.explore_levels') }} <i class="bi bi-arrow-right ms-1"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-0">{{ __('messages.no_data') }}</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

@endsection

@push('styles')
<style>
    .category-card { transition: all 0.2s; }
    .category-card:hover { transform: translateY(-4px); box-shadow: 0 15px 35px rgba(79,70,229,0.12) !important; }
</style>
@endpush