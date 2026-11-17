@extends('layouts.user')

@section('title', 'Start Quiz')
@section('page_title', 'Start Quiz')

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
                            <small class="text-muted">Questions</small>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="border rounded p-3">
                            <i class="bi bi-clock fs-4 text-primary"></i>
                            <div class="fw-bold mt-1">{{ $level->duration_minutes }}m</div>
                            <small class="text-muted">Duration</small>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="border rounded p-3">
                            <i class="bi bi-trophy fs-4 text-primary"></i>
                            <div class="fw-bold mt-1">{{ $level->pass_mark }}%</div>
                            <small class="text-muted">Pass Mark</small>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info small">
                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle"></i> Instructions</h6>
                    <ul class="mb-0 ps-3">
                        <li>প্রতিটা প্রশ্নে একটি সঠিক উত্তর আছে।</li>
                        <li>Timer শেষ হলে quiz auto-submit হবে।</li>
                        <li>আপনি চাইলে প্রশ্ন skip করতে পারেন।</li>
                        @if($level->negative_marking_enabled)
                            <li class="text-danger">
                                <strong>Negative marking:</strong>
                                প্রতিটা ভুল উত্তরে {{ $level->negative_marks_per_wrong }} মার্ক কাটা যাবে।
                            </li>
                        @endif
                        <li>Pass mark {{ $level->pass_mark }}% পেলে পরের level unlock হবে।</li>
                    </ul>
                </div>

                <form action="{{ route('user.levels.begin', $level) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-play-fill"></i> Start Quiz Now
                    </button>
                </form>
                <a href="{{ route('user.categories.show', $level->category) }}"
                   class="btn btn-outline-secondary w-100 mt-2">
                    Cancel
                </a>
            </div>
        </div>
    </div>
</div>

@endsection