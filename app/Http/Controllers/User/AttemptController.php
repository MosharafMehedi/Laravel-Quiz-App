<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AttemptAnswer;
use App\Models\Level;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\UserLevelProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttemptController extends Controller
{
    public function show(QuizAttempt $attempt)
    {
        // Ownership check
        if ($attempt->user_id !== auth()->id()) {
            abort(403);
        }

        if ($attempt->status->value !== 'in_progress') {
            return redirect()->route('user.attempts.result', $attempt);
        }

        // Expiry check
        if ($attempt->isExpired()) {
            $this->submitAttempt($attempt, []); // auto-submit with whatever exists
            return redirect()->route('user.attempts.result', $attempt)
                ->with('error', 'Time expired. Your attempt was auto-submitted.');
        }

        $attempt->load('level');
        $questions = Question::where('level_id', $attempt->level_id)
            ->where('status', 1)
            ->with(['options' => fn ($q) => $q->select('id', 'question_id', 'option_bn', 'option_en')])
            ->get();

        $existingAnswers = AttemptAnswer::where('attempt_id', $attempt->id)
            ->pluck('option_id', 'question_id')
            ->toArray();

        $remainingSeconds = $attempt->remainingSeconds();

        return view('user.attempts.show', compact('attempt', 'questions', 'existingAnswers', 'remainingSeconds'));
    }

    public function submit(Request $request, QuizAttempt $attempt)
    {
        if ($attempt->user_id !== auth()->id()) {
            abort(403);
        }

        if ($attempt->status->value !== 'in_progress') {
            return response()->json(['error' => 'Attempt already submitted.'], 400);
        }

        $answers = $request->input('answers', []); // [question_id => option_id|null]

        $this->submitAttempt($attempt, $answers);

        return response()->json([
            'success' => true,
            'redirect' => route('user.attempts.result', $attempt),
        ]);
    }

    private function submitAttempt(QuizAttempt $attempt, array $answers): void
    {
        DB::transaction(function () use ($attempt, $answers) {
            $level = $attempt->level;
            $questions = Question::where('level_id', $level->id)
                ->where('status', 1)
                ->with('options')
                ->get();

            $correctCount = 0;
            $wrongCount = 0;
            $skippedCount = 0;
            $score = 0.0;

            $negativeEnabled = (bool) $level->negative_marking_enabled;
            $negativeValue = (float) $level->negative_marks_per_wrong;

            foreach ($questions as $question) {
                $selectedOptionId = $answers[$question->id] ?? null;

                if (!$selectedOptionId) {
                    AttemptAnswer::updateOrCreate(
                        ['attempt_id' => $attempt->id, 'question_id' => $question->id],
                        ['option_id' => null, 'is_correct' => 0]
                    );
                    $skippedCount++;
                    continue;
                }

                $correctOption = $question->options->firstWhere('is_correct', true);
                $isCorrect = $correctOption && $correctOption->id == $selectedOptionId;

                AttemptAnswer::updateOrCreate(
                    ['attempt_id' => $attempt->id, 'question_id' => $question->id],
                    ['option_id' => $selectedOptionId, 'is_correct' => $isCorrect ? 1 : 0]
                );

                if ($isCorrect) {
                    $correctCount++;
                    $score += (float) $question->marks;
                } else {
                    $wrongCount++;
                    if ($negativeEnabled) {
                        $score -= $negativeValue;
                    }
                }
            }

            $score = max(0, $score);

            $attempt->update([
                'correct_count' => $correctCount,
                'wrong_count' => $wrongCount,
                'skipped_count' => $skippedCount,
                'score' => $score,
                'duration_taken' => $attempt->started_at
                    ? now()->diffInSeconds($attempt->started_at)
                    : 0,
                'completed_at' => now(),
                'status' => 'completed',
            ]);

            // Update progress
            $progress = UserLevelProgress::firstOrCreate(
                ['user_id' => $attempt->user_id, 'level_id' => $level->id],
                ['is_unlocked' => 1, 'unlocked_by' => 'auto', 'unlocked_at' => now()]
            );
            $progress->increment('attempt_count');
            $progress->updateBestScore($score);

            // Auto-unlock next level if passed (only if unlock_type = auto)
            $percentage = $level->total_marks > 0
                ? ($score / $level->total_marks) * 100
                : 0;

            if ($percentage >= $level->pass_mark && $level->unlock_type === 'auto') {
                $next = $level->nextLevel();
                if ($next) {
                    UserLevelProgress::firstOrCreate(
                        ['user_id' => $attempt->user_id, 'level_id' => $next->id],
                        [
                            'is_unlocked' => 1,
                            'unlocked_by' => 'auto',
                            'unlocked_at' => now(),
                        ]
                    );
                }
            }
        });
    }

    public function result(QuizAttempt $attempt)
    {
        if ($attempt->user_id !== auth()->id()) {
            abort(403);
        }

        $attempt->load(['level.category', 'answers.question.options', 'answers.option']);

        return view('user.attempts.result', compact('attempt'));
    }

    public function index()
    {
        $attempts = QuizAttempt::with('level.category')
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->paginate(15);

        return view('user.attempts.index', compact('attempts'));
    }
}