@extends('layouts.user')

@section('title', 'Quiz Attempt')
@section('page_title', 'Quiz')

@push('styles')
<style>
    .quiz-header {
        position: sticky;
        top: 0;
        z-index: 900;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem 1rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    }
    .timer-badge {
        font-size: 1.2rem;
        font-weight: 700;
        background: #ef4444;
        color: #fff;
        padding: 0.4rem 1rem;
        border-radius: 0.6rem;
    }
    .timer-badge.warning { background: #f59e0b; }
    .timer-badge.danger { background: #dc2626; animation: pulse 1s infinite; }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    .question-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        margin-bottom: 1rem;
    }
    .option-label {
        border: 2px solid #e2e8f0;
        border-radius: 0.6rem;
        padding: 0.85rem 1rem;
        cursor: pointer;
        display: block;
        transition: all 0.15s;
        margin-bottom: 0.5rem;
    }
    .option-label:hover {
        border-color: #4f46e5;
        background: #f5f3ff;
    }
    .option-label input:checked + span {
        font-weight: 600;
    }
    .option-label.checked {
        border-color: #4f46e5;
        background: #eef2ff;
    }
</style>
@endpush

@section('content')

<div class="quiz-header d-flex justify-content-between align-items-center">
    <div>
        <div class="fw-bold">{{ $attempt->level->localizedName() }}</div>
        <small class="text-muted">{{ $attempt->level->category->localizedName() }}</small>
    </div>
    <div class="text-center">
        <div class="timer-badge" id="timer">--:--</div>
        <small class="text-muted">Time Left</small>
    </div>
    <div class="text-end">
        <div class="fw-bold"><span id="answeredCount">0</span> / {{ $questions->count() }}</div>
        <small class="text-muted">Answered</small>
    </div>
</div>

<div class="container-fluid mt-3">
    @if($questions->isEmpty())
        <div class="alert alert-warning">এই level এ কোনো question নেই।</div>
    @else
        <form id="quizForm">
            @foreach($questions as $index => $question)
                <div class="card question-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-primary">Q{{ $index + 1 }}</span>
                            <small class="text-muted">{{ $question->marks }} marks</small>
                        </div>
                        <h6 class="fw-bold mb-3">{{ $question->localizedQuestion() }}</h6>

                        @foreach($question->options as $opt)
                            <label class="option-label {{ ($existingAnswers[$question->id] ?? null) == $opt->id ? 'checked' : '' }}">
                                <input type="radio" name="answers[{{ $question->id }}]"
                                       value="{{ $opt->id }}" class="d-none"
                                       {{ ($existingAnswers[$question->id] ?? null) == $opt->id ? 'checked' : '' }}
                                       onchange="markChecked(this)">
                                <span>{{ $opt->localizedOption() }}</span>
                            </label>
                        @endforeach

                        <div class="text-end mt-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                    onclick="skipQuestion({{ $question->id }})">
                                <i class="bi bi-skip-forward"></i> Skip
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="sticky-bottom bg-white border-top p-3 mt-3 d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    <i class="bi bi-info-circle"></i> Submit করার আগে সব উত্তর যাচাই করুন।
                </div>
                <button type="button" class="btn btn-success px-4 fw-semibold" onclick="submitQuiz()">
                    <i class="bi bi-check-lg"></i> Submit Quiz
                </button>
            </div>
        </form>
    @endif
</div>

@endsection

@push('scripts')
<script>
    const attemptId = {{ $attempt->id }};
    const totalQuestions = {{ $questions->count() }};
    let remaining = {{ $remainingSeconds }};
    const submitUrl = "{{ route('user.attempts.submit', $attempt) }}";
    const resultUrl = "{{ route('user.attempts.result', $attempt) }}";

    // Timer
    function updateTimer() {
        const timerEl = document.getElementById('timer');

        if (remaining <= 0) {
            timerEl.textContent = '00:00';
            autoSubmit();
            return;
        }

        const m = Math.floor(remaining / 60).toString().padStart(2, '0');
        const s = (remaining % 60).toString().padStart(2, '0');
        timerEl.textContent = `${m}:${s}`;

        timerEl.classList.remove('warning', 'danger');
        if (remaining <= 30) timerEl.classList.add('danger');
        else if (remaining <= 120) timerEl.classList.add('warning');

        remaining--;
    }

    updateTimer();
    const timerInterval = setInterval(updateTimer, 1000);

    // Answer counter
    function updateAnsweredCount() {
        const checked = document.querySelectorAll('input[type="radio"]:checked').length;
        document.getElementById('answeredCount').textContent = checked;
    }
    updateAnsweredCount();

    // Checked style
    function markChecked(radio) {
        document.querySelectorAll(`input[name="${radio.name}"]`).forEach(r => {
            r.closest('.option-label').classList.remove('checked');
        });
        radio.closest('.option-label').classList.add('checked');
        updateAnsweredCount();
    }

    // Skip — uncheck current
    function skipQuestion(questionId) {
        document.querySelectorAll(`input[name="answers[${questionId}]"]`).forEach(r => {
            r.checked = false;
            r.closest('.option-label').classList.remove('checked');
        });
        updateAnsweredCount();
    }

    // Gather answers
    function collectAnswers() {
        const answers = {};
        document.querySelectorAll('input[type="radio"]:checked').forEach(r => {
            const match = r.name.match(/answers\[(\d+)\]/);
            if (match) answers[match[1]] = r.value;
        });
        return answers;
    }

    // Submit
    async function submitQuiz(isAuto = false) {
        if (!isAuto && !confirm('Submit your quiz now?')) return;

        clearInterval(timerInterval);

        try {
            const response = await fetch(submitUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ answers: collectAnswers() }),
            });
            const data = await response.json();

            if (data.success) {
                window.location.href = data.redirect;
            } else {
                alert(data.error || 'Submission failed.');
            }
        } catch (e) {
            alert('Network error. Please try again.');
        }
    }

    function autoSubmit() {
        alert('Time up! Your quiz will be auto-submitted.');
        submitQuiz(true);
    }

    // Warn before leaving
    window.addEventListener('beforeunload', function (e) {
        e.preventDefault();
        e.returnValue = '';
    });
</script>
@endpush