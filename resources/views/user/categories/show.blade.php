@extends('layouts.user')

@section('title', $category->localizedName())
@section('page_title', $category->localizedName())

@section('content')

<div class="mb-4">
    <a href="{{ route('user.categories.index') }}" class="text-decoration-none small text-muted">
        <i class="bi bi-arrow-left"></i> {{ __('messages.back_to_categories') }}
    </a>
    <div class="d-flex align-items-center gap-3 mt-2">
        <div class="display-5">{{ $category->icon ?? '📚' }}</div>
        <div>
            <h2 class="h3 fw-bold mb-1">{{ $category->localizedName() }}</h2>
            <p class="text-muted mb-0">{{ $category->localizedDescription() }}</p>
        </div>
    </div>
</div>

<div class="row g-3">
    @forelse($levelData as $data)
        @php $level = $data->level; @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 {{ !$data->is_unlocked ? 'opacity-75' : '' }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-primary-subtle text-primary-emphasis">
                            {{ __('messages.level') }} {{ $level->serial }}
                        </span>
                        @if(!$data->is_unlocked)
                            <i class="bi bi-lock-fill text-muted fs-5"></i>
                        @elseif($data->is_completed)
                            <i class="bi bi-trophy-fill text-warning fs-5"></i>
                        @else
                            <i class="bi bi-unlock-fill text-success fs-5"></i>
                        @endif
                    </div>
                    <h5 class="fw-bold mb-1">{{ $level->localizedName() }}</h5>
                    <p class="text-muted small mb-3">
                        {{ $level->questions()->where('status', 1)->count() }} {{ __('messages.questions_count') }} ·
                        {{ $level->duration_minutes }} {{ __('messages.minutes') }} ·
                        {{ __('messages.pass_mark_short') }}: {{ $level->pass_mark }}%
                    </p>

                    @if($data->attempt_count > 0)
                        <div class="small mb-2">
                            <span class="text-muted">{{ __('messages.best_score') }}:</span>
                            <strong class="text-primary">{{ $data->best_score }}</strong>
                            <span class="text-muted">/ {{ $data->total_marks }}</span>
                        </div>
                    @endif

                    @if($data->is_unlocked)
                        <a href="{{ route('user.levels.start', $level) }}" class="btn btn-primary w-100">
                            <i class="bi bi-play-fill"></i> {{ $data->attempt_count > 0 ? __('messages.retake_quiz') : __('messages.start_quiz') }}
                        </a>
                    @else
                        <button class="btn btn-secondary w-100" disabled>
                            <i class="bi bi-lock-fill"></i> {{ __('messages.locked') }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-0">{{ __('messages.no_levels') }}</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

@endsection