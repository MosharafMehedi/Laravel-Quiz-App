@extends('layouts.user')

@section('title', __('messages.quiz_result'))
@section('page_title', __('messages.quiz_result'))

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body text-center p-4">
                @if($attempt->isPassed())
                    <i class="bi bi-trophy-fill display-3 text-warning"></i>
                    <h2 class="fw-bold mt-2 text-success">{{ __('messages.congratulations') }}</h2>
                    <p class="text-muted">{{ __('messages.you_passed_level') }}</p>
                @else
                    <i class="bi bi-emoji-frown-fill display-3 text-danger"></i>
                    <h2 class="fw-bold mt-2 text-danger">{{ __('messages.better_luck') }}</h2>
                    <p class="text-muted">
                        {{ __('messages.pass_mark_msg', ['pass' => $attempt->level->pass_mark, 'scored' => $attempt->percentage()]) }}
                    </p>
                @endif

                <div class="row g-3 mt-3">
                    <div class="col-6 col-md-3">
                        <div class="border rounded p-2">
                            <div class="fw-bold fs-5 text-primary">{{ $attempt->score }}</div>
                            <small class="text-muted">{{ __('messages.score') }} / {{ $attempt->level->total_marks }}</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="border rounded p-2">
                            <div class="fw-bold fs-5 text-success">{{ $attempt->correct_count }}</div>
                            <small class="text-muted">{{ __('messages.correct') }}</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="border rounded p-2">
                            <div class="fw-bold fs-5 text-danger">{{ $attempt->wrong_count }}</div>
                            <small class="text-muted">{{ __('messages.wrong') }}</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="border rounded p-2">
                            <div class="fw-bold fs-5 text-secondary">{{ $attempt->skipped_count }}</div>
                            <small class="text-muted">{{ __('messages.skipped') }}</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 justify-content-center mt-4">
                    <a href="{{ route('user.categories.show', $attempt->level->category) }}" class="btn btn-primary">
                        <i class="bi bi-arrow-left"></i> {{ __('messages.back_to_levels') }}
                    </a>
                    <a href="{{ route('user.attempts.index') }}" class="btn btn-outline-secondary">{{ __('messages.all_attempts') }}</a>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-3">{{ __('messages.answer_review') }}</h5>
        @foreach($attempt->answers as $i => $ans)
            <div class="card border-0 shadow-sm mb-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold">
                            {{ __('messages.question_number', ['num' => $i + 1]) }}:
                            {{ $ans->question->localizedQuestion() }}
                        </span>
                        <span class="badge bg-{{ $ans->is_correct ? 'success' : ($ans->option_id ? 'danger' : 'secondary') }}">
                            {{ $ans->is_correct ? '✓' : ($ans->option_id ? '✗' : '–') }}
                        </span>
                    </div>
                    <div class="row g-2 small">
                        @foreach($ans->question->options as $opt)
                            <div class="col-md-6">
                                <div class="p-2 rounded border
                                    {{ $opt->is_correct ? 'bg-success-subtle border-success' : '' }}
                                    {{ $ans->option_id == $opt->id && !$opt->is_correct ? 'bg-danger-subtle border-danger' : '' }}">
                                    {{ $opt->localizedOption() }}
                                    @if($opt->is_correct) <i class="bi bi-check-circle-fill text-success"></i> @endif
                                    @if($ans->option_id == $opt->id && !$opt->is_correct) <i class="bi bi-x-circle-fill text-danger"></i> @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection