@extends('layouts.user')

@section('title', __('messages.start_quiz'))
@section('page_title', __('messages.start_quiz'))

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="display-4 text-primary mb-2"><i class="bi bi-patch-question-fill"></i></div>
                    <h3 class="fw-bold mb-1">{{ $level->localizedName() }}</h3>
                    <p class="text-muted">{{ $level->category->localizedName() }}</p>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-4 text-center">
                        <div class="border rounded p-3">
                            <i class="bi bi-question-circle fs-4 text-primary"></i>
                            <div class="fw-bold mt-1">{{ $questionCount }}</div>
                            <small class="text-muted">{{ __('messages.questions_count') }}</small>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="border rounded p-3">
                            <i class="bi bi-clock fs-4 text-primary"></i>
                            <div class="fw-bold mt-1">{{ $level->duration_minutes }}m</div>
                            <small class="text-muted">{{ __('messages.duration') }}</small>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="border rounded p-3">
                            <i class="bi bi-trophy fs-4 text-primary"></i>
                            <div class="fw-bold mt-1">{{ $level->pass_mark }}%</div>
                            <small class="text-muted">{{ __('messages.pass_mark') }}</small>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info small">
                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle"></i> {{ __('messages.instructions') }}</h6>
                    <ul class="mb-0 ps-3">
                        <li>{{ __('messages.instruction_1') }}</li>
                        <li>{{ __('messages.instruction_2') }}</li>
                        <li>{{ __('messages.instruction_3') }}</li>
                        @if($level->negative_marking_enabled)
                            <li class="text-danger">
                                <strong>{{ __('messages.negative_marking') }}:</strong>
                                {{ __('messages.instruction_negative', ['marks' => $level->negative_marks_per_wrong]) }}
                            </li>
                        @endif
                        <li>{{ __('messages.instruction_pass', ['mark' => $level->pass_mark]) }}</li>
                    </ul>
                </div>

                <form action="{{ route('user.levels.begin', $level) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-play-fill"></i> {{ __('messages.start_quiz_now') }}
                    </button>
                </form>
                <a href="{{ route('user.categories.show', $level->category) }}" class="btn btn-outline-secondary w-100 mt-2">
                    {{ __('messages.cancel') }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection