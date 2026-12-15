@extends('layouts.user')

@section('title', __('messages.dashboard'))
@section('page_title', __('messages.dashboard'))

@section('content')

<div class="mb-4">
    <h2 class="h3 fw-bold mb-1">{{ __('messages.welcome') }}, {{ auth()->user()->name }}! 👋</h2>
</div>

@if($inProgress)
    <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>{{ __('messages.in_progress') }}:</strong>
            {{ $inProgress->level->localizedName() }} ({{ $inProgress->level->category->localizedName() }})
        </div>
        <a href="{{ route('user.attempts.show', $inProgress) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-play-fill"></i> {{ __('messages.resume') }}
        </a>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-clipboard-check fs-3 text-primary"></i>
                <h3 class="fw-bold mt-2 mb-0">{{ bn_number($totalAttempts) }}</h3>
                <small class="text-muted">{{ __('messages.total_attempts') }}</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-unlock fs-3 text-success"></i>
                <h3 class="fw-bold mt-2 mb-0">
                    {{ bn_number($levelsUnlocked) }} <small class="text-muted fs-6">/ {{ bn_number($totalLevels) }}</small>
                </h3>
                <small class="text-muted">{{ __('messages.levels_unlocked') }}</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-trophy fs-3 text-warning"></i>
                <h3 class="fw-bold mt-2 mb-0">{{ bn_number($bestScore) }}</h3>
                <small class="text-muted">{{ __('messages.best_score') }}</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-grid fs-3 text-info"></i>
                <h3 class="fw-bold mt-2 mb-0">{{ bn_number($categoryProgress->count()) }}</h3>
                <small class="text-muted">{{ __('messages.categories') }}</small>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">{{ __('messages.continue_learning') }}</h5>
        <a href="{{ route('user.categories.index') }}" class="btn btn-sm btn-outline-primary">
            {{ __('messages.view_all') }} <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @forelse($categoryProgress as $cp)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('user.categories.show', $cp->category) }}" class="text-decoration-none">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="fs-4">{{ $cp->category->icon ?? '📚' }}</span>
                                <strong class="text-dark">{{ $cp->category->localizedName() }}</strong>
                            </div>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: {{ $cp->percent }}%;"></div>
                            </div>
                            <small class="text-muted">
                                {{ __('messages.levels_unlocked_count', ['count' => bn_number($cp->unlocked), 'total' => bn_number($cp->total_levels)]) }}
                                ({{ bn_number($cp->percent) }}%)
                            </small>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-muted text-center py-3">{{ __('messages.no_data') }}</div>
            @endforelse
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">{{ __('messages.recent_attempts') }}</h5>
        <a href="{{ route('user.attempts.index') }}" class="btn btn-sm btn-outline-primary">{{ __('messages.view_all') }}</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('messages.level') }}</th>
                        <th>{{ __('messages.score') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.date') }}</th>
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
                                <strong>{{ bn_number($a->score) }}</strong>
                                <small class="text-muted">/ {{ bn_number($a->level->total_marks ?? 0) }}</small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $a->status->value === 'completed' ? 'success' : ($a->status->value === 'in_progress' ? 'warning' : 'secondary') }}-subtle">
                                    {{ $a->status->label() }}
                                </span>
                            </td>
                            <td><small>{{ $a->started_at ? bn_date($a->started_at, 'd M, Y H:i') : '—' }}</small></td>
                            <td>
                                @if($a->status->value === 'in_progress')
                                    <a href="{{ route('user.attempts.show', $a) }}" class="btn btn-sm btn-warning">{{ __('messages.resume') }}</a>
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
                                {{ __('messages.no_attempts_msg') }}
                                <a href="{{ route('user.categories.index') }}" class="ms-2">{{ __('messages.start_now') }}</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection