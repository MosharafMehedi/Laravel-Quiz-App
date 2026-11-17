@extends('layouts.user')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')

{{-- Welcome + In-progress banner --}}
<div class="mb-4">
    <h2 class="h3 fw-bold mb-1">স্বাগতম, {{ auth()->user()->name }}! 👋</h2>
    <p class="text-muted mb-0">আপনার কুইজ যাত্রা এখান থেকে শুরু করুন।</p>
</div>

@if($inProgress)
    <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>চলমান কুইজ:</strong>
            {{ $inProgress->level->localizedName() }} ({{ $inProgress->level->category->localizedName() }})
        </div>
        <a href="{{ route('user.attempts.show', $inProgress) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-play-fill"></i> Resume Now
        </a>
    </div>
@endif

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-clipboard-check fs-3 text-primary"></i>
                <h3 class="fw-bold mt-2 mb-0">{{ $totalAttempts }}</h3>
                <small class="text-muted">Total Attempts</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-unlock fs-3 text-success"></i>
                <h3 class="fw-bold mt-2 mb-0">{{ $levelsUnlocked }} <small class="text-muted fs-6">/ {{ $totalLevels }}</small></h3>
                <small class="text-muted">Levels Unlocked</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-trophy fs-3 text-warning"></i>
                <h3 class="fw-bold mt-2 mb-0">{{ $bestScore }}</h3>
                <small class="text-muted">Best Score</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-grid fs-3 text-info"></i>
                <h3 class="fw-bold mt-2 mb-0">{{ $categoryProgress->count() }}</h3>
                <small class="text-muted">Categories</small>
            </div>
        </div>
    </div>
</div>

{{-- Category Progress --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Continue Learning</h5>
        <a href="{{ route('user.categories.index') }}" class="btn btn-sm btn-outline-primary">
            All Categories <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @forelse($categoryProgress as $cp)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('user.categories.show', $cp->category) }}"
                       class="text-decoration-none">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fs-4">{{ $cp->category->icon ?? '📚' }}</span>
                                <strong class="text-dark">{{ $cp->category->localizedName() }}</strong>
                            </div>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: {{ $cp->percent }}%;"></div>
                            </div>
                            <small class="text-muted">
                                {{ $cp->unlocked }} / {{ $cp->total_levels }} levels ({{ $cp->percent }}%)
                            </small>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-muted text-center py-3">কোনো category নেই।</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent Attempts --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Recent Attempts</h5>
        <a href="{{ route('user.attempts.index') }}" class="btn btn-sm btn-outline-primary">
            View All <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Level</th>
                        <th>Score</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAttempts as $a)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $a->level->localizedName() ?? '—' }}</div>
                                <small class="text-muted">{{ $a->level->category->localizedName() ?? '' }}</small>
                            </td>
                            <td>
                                <strong>{{ $a->score }}</strong>
                                <small class="text-muted">/ {{ $a->level->total_marks ?? 0 }}</small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $a->status->value === 'completed' ? 'success' : ($a->status->value === 'in_progress' ? 'warning' : 'secondary') }}-subtle">
                                    {{ $a->status->label() }}
                                </span>
                            </td>
                            <td><small>{{ $a->started_at?->format('d M, Y H:i') ?? '—' }}</small></td>
                            <td>
                                @if($a->status->value === 'in_progress')
                                    <a href="{{ route('user.attempts.show', $a) }}" class="btn btn-sm btn-warning">Resume</a>
                                @else
                                    <a href="{{ route('user.attempts.result', $a) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                আপনি এখনো কোনো quiz দেননি।
                                <a href="{{ route('user.categories.index') }}" class="ms-2">শুরু করুন</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection