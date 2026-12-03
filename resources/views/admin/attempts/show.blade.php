@extends('layouts.admin')

@section('title', __('messages.attempts') . ' #' . $attempt->id)
@section('page_title', __('messages.attempts') . ' #' . $attempt->id)

@section('content')

<div class="mb-3">
    <a href="{{ route('admin.attempts.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> {{ __('messages.back') }}
    </a>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="small text-muted mb-1">{{ __('messages.score') }}</div>
                <h3 class="fw-bold text-primary mb-0">{{ $attempt->score }}</h3>
                <small class="text-muted">/ {{ $attempt->level->total_marks ?? 0 }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="small text-muted mb-1">%</div>
                <h3 class="fw-bold text-{{ $attempt->isPassed() ? 'success' : 'danger' }} mb-0">
                    {{ $attempt->percentage() }}%
                </h3>
                <small class="text-{{ $attempt->isPassed() ? 'success' : 'danger' }}">
                    {{ $attempt->isPassed() ? __('messages.passed') : __('messages.failed') }}
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="small text-muted mb-1">{{ __('messages.correct') }} / {{ __('messages.wrong') }} / {{ __('messages.skipped') }}</div>
                <h5 class="fw-bold mb-0">
                    <span class="text-success">{{ $attempt->correct_count }}</span> /
                    <span class="text-danger">{{ $attempt->wrong_count }}</span> /
                    <span class="text-secondary">{{ $attempt->skipped_count }}</span>
                </h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="small text-muted mb-1">{{ __('messages.duration') }}</div>
                <h5 class="fw-bold mb-0">{{ gmdate('i:s', $attempt->duration_taken) }}</h5>
                <small class="text-muted">/ {{ $attempt->level->duration_minutes }}:00</small>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white">
        <div class="row">
            <div class="col-md-4"><strong>{{ __('messages.users') }}:</strong> {{ $attempt->user->name ?? '—' }}</div>
            <div class="col-md-4"><strong>{{ __('messages.level') }}:</strong>
                {{ $attempt->level->name_en ?? '—' }}
                ({{ $attempt->level->category->name_en ?? '' }})
            </div>
            <div class="col-md-4"><strong>{{ __('messages.status') }}:</strong>
                <span class="badge bg-{{ $attempt->status->value === 'completed' ? 'success' : ($attempt->status->value === 'in_progress' ? 'warning' : 'secondary') }}-subtle">
                    {{ $attempt->status->label() }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">{{ __('messages.answer_review') }}</div>
    <div class="card-body">
        @foreach($attempt->answers as $i => $ans)
            <div class="border rounded p-3 mb-3 {{ $ans->is_correct ? 'border-success bg-success-subtle' : ($ans->option_id ? 'border-danger bg-danger-subtle' : 'border-secondary bg-light') }}">
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-semibold">{{ __('messages.question_number', ['num' => $i + 1]) }}: {{ $ans->question->localizedQuestion() }}</span>
                    <span class="badge bg-{{ $ans->is_correct ? 'success' : ($ans->option_id ? 'danger' : 'secondary') }}">
                        {{ $ans->is_correct ? '✓' : ($ans->option_id ? '✗' : '–') }}
                    </span>
                </div>
                <div class="row g-2 small">
                    @foreach($ans->question->options as $opt)
                        <div class="col-md-6">
                            <div class="p-2 rounded
                                {{ $opt->is_correct ? 'bg-success text-white' : '' }}
                                {{ $ans->option_id == $opt->id && !$opt->is_correct ? 'bg-danger text-white' : '' }}
                                {{ !$opt->is_correct && $ans->option_id != $opt->id ? 'bg-white border' : '' }}">
                                {{ $opt->localizedOption() }}
                                @if($opt->is_correct) <i class="bi bi-check-circle-fill"></i> @endif
                                @if($ans->option_id == $opt->id && !$opt->is_correct) <i class="bi bi-x-circle-fill"></i> @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection