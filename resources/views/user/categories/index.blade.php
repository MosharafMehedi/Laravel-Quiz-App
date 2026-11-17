@extends('layouts.user')

@section('title', 'Categories')
@section('page_title', 'Categories')

@section('content')

<div class="mb-4">
    <h2 class="h3 fw-bold mb-1">বিষয়সমূহ</h2>
    <p class="text-muted">যেকোনো একটি বিষয় বেছে নিয়ে কুইজ শুরু করুন</p>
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
                                {{ $unlockedCounts[$cat->id] ?? 0 }} / {{ $cat->levels()->count() }} unlocked
                            </span>
                        </div>
                        <h5 class="fw-bold mb-1">{{ $cat->localizedName() }}</h5>
                        <p class="text-muted small mb-3">
                            {{ $cat->localizedDescription() ?: 'এই বিষয়ে level-by-level কুইজ দিন।' }}
                        </p>
                        <div class="d-flex align-items-center text-primary fw-semibold small">
                            Explore Levels <i class="bi bi-arrow-right ms-1"></i>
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
                    <p class="text-muted mb-0">কোনো category এখনো available নেই।</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

@endsection

@push('styles')
<style>
    .category-card { transition: all 0.2s; }
    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(79,70,229,0.12) !important;
    }
</style>
@endpush