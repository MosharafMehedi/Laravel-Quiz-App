<?php

namespace App\Http\Controllers\Api;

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
    public function start(Level $level)
    {
        if (!$level->status) {
            return response()->json(['success' => false, 'message' => 'Level not found.'], 404);
        }

        $user = auth()->user();

        if (!$level->isUnlockedFor($user)) {
            return response()->json([
                'success' => false,
                'message' => 'This level is locked.',
            ], 403);
        }

        $existing = QuizAttempt::where('user_id', $user->id)
            ->where('level_id', $level->id)
            ->where('status', 'in_progress')
            ->first();

        if ($existing) {
            if ($existing->isExpired()) {
                $existing->update(['status' => 'expired', 'completed_at' => now()]);
            } else {
                return response()->json([
                    'success' => true,
                    'message' => 'Resumed existing attempt.',
                    'data' => $this->attemptPayload($existing, true),
                ]);
            }
        }

        $questions = $level->questions()->where('status', 1)->get();
        if ($questions->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No questions in this level.',
            ], 400);
        }

        $attempt = QuizAttempt::create([
            'user_id' => $user->id,
            'level_id' => $level->id,
            'total_questions' => $questions->count(),
            'started_at' => now(),
            'status' => 'in_progress',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Attempt started.',
            'data' => $this->attemptPayload($attempt, true),
        ], 201);
    }

    public function show(QuizAttempt $attempt)
    {
        if ($attempt->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $withQuestions = $attempt->status->value === 'in_progress';

        return response()->json([
            'success' => true,
            'data' => $this->attemptPayload($attempt, $withQuestions),
        ]);
    }

    public function submit(Request $request, QuizAttempt $attempt)
    {
        if ($attempt->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        if ($attempt->status->value !== 'in_progress') {
            return response()->json(['success' => false, 'message' => 'Attempt already submitted.'], 400);
        }

        $request->validate([
            'answers' => 'array',
            'answers.*' => 'nullable|integer|exists:options,id',
        ]);

        $answers = $request->input('answers', []);

        DB::transaction(function () use ($attempt, $answers) {
            $level = $attempt->level;
            $questions = Question::where('level_id', $level->id)
                ->where('status', 1)->with('options')->get();

            $correct = 0; $wrong = 0; $skip = 0; $score = 0.0;
            $negEnabled = (bool) $level->negative_marking_enabled;
            $negValue = (float) $level->negative_marks_per_wrong;

            foreach ($questions as $q) {
                $selectedId = $answers[$q->id] ?? null;

                if (!$selectedId) {
                    AttemptAnswer::updateOrCreate(
                        ['attempt_id' => $attempt->id, 'question_id' => $q->id],
                        ['option_id' => null, 'is_correct' => 0]
                    );
                    $skip++;
                    continue;
                }

                $correctOpt = $q->options->firstWhere('is_correct', true);
                $isCorrect = $correctOpt && $correctOpt->id == $selectedId;

                AttemptAnswer::updateOrCreate(
                    ['attempt_id' => $attempt->id, 'question_id' => $q->id],
                    ['option_id' => $selectedId, 'is_correct' => $isCorrect ? 1 : 0]
                );

                if ($isCorrect) {
                    $correct++;
                    $score += (float) $q->marks;
                } else {
                    $wrong++;
                    if ($negEnabled) $score -= $negValue;
                }
            }

            $score = max(0, $score);

            $attempt->update([
                'correct_count' => $correct,
                'wrong_count' => $wrong,
                'skipped_count' => $skip,
                'score' => $score,
                'duration_taken' => $attempt->started_at ? now()->diffInSeconds($attempt->started_at) : 0,
                'completed_at' => now(),
                'status' => 'completed',
            ]);

            $progress = UserLevelProgress::firstOrCreate(
                ['user_id' => $attempt->user_id, 'level_id' => $level->id],
                ['is_unlocked' => 1, 'unlocked_by' => 'auto', 'unlocked_at' => now()]
            );
            $progress->increment('attempt_count');
            $progress->updateBestScore($score);

            $pct = $level->total_marks > 0 ? ($score / $level->total_marks) * 100 : 0;
            if ($pct >= $level->pass_mark && $level->unlock_type === 'auto') {
                $next = $level->nextLevel();
                if ($next) {
                    UserLevelProgress::firstOrCreate(
                        ['user_id' => $attempt->user_id, 'level_id' => $next->id],
                        ['is_unlocked' => 1, 'unlocked_by' => 'auto', 'unlocked_at' => now()]
                    );
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Quiz submitted.',
            'data' => $this->attemptPayload($attempt->fresh(), false),
        ]);
    }

    public function history()
    {
        $attempts = QuizAttempt::with('level.category')
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $attempts->through(function ($a) {
                return [
                    'id' => $a->id,
                    'level_id' => $a->level_id,
                    'level_name' => $a->level->localizedName() ?? null,
                    'category_name' => $a->level->category->localizedName() ?? null,
                    'score' => (float) $a->score,
                    'total_marks' => $a->level->total_marks ?? 0,
                    'correct_count' => $a->correct_count,
                    'wrong_count' => $a->wrong_count,
                    'skipped_count' => $a->skipped_count,
                    'status' => $a->status->value,
                    'started_at' => $a->started_at?->toIso8601String(),
                    'completed_at' => $a->completed_at?->toIso8601String(),
                ];
            }),
        ]);
    }

    private function attemptPayload(QuizAttempt $attempt, bool $withQuestions = false): array
    {
        $attempt->loadMissing('level.category');
        $data = [
            'id' => $attempt->id,
            'level_id' => $attempt->level_id,
            'level_name' => $attempt->level->localizedName(),
            'category_name' => $attempt->level->category->localizedName(),
            'status' => $attempt->status->value,
            'total_questions' => $attempt->total_questions,
            'score' => (float) $attempt->score,
            'total_marks' => $attempt->level->total_marks,
            'correct_count' => $attempt->correct_count,
            'wrong_count' => $attempt->wrong_count,
            'skipped_count' => $attempt->skipped_count,
            'started_at' => $attempt->started_at?->toIso8601String(),
            'completed_at' => $attempt->completed_at?->toIso8601String(),
            'remaining_seconds' => $attempt->remainingSeconds(),
        ];

        if ($withQuestions && $attempt->status->value === 'in_progress') {
            $questions = Question::where('level_id', $attempt->level_id)
                ->where('status', 1)
                ->with('options:id,question_id,option_bn,option_en')
                ->get();

            $existingAnswers = AttemptAnswer::where('attempt_id', $attempt->id)
                ->pluck('option_id', 'question_id')->toArray();

            $data['questions'] = $questions->map(function ($q) use ($existingAnswers) {
                return [
                    'id' => $q->id,
                    'question' => $q->localizedQuestion(),
                    'marks' => (float) $q->marks,
                    'selected_option_id' => $existingAnswers[$q->id] ?? null,
                    'options' => $q->options->map(fn ($o) => [
                        'id' => $o->id,
                        'text' => $o->localizedOption(),
                    ]),
                ];
            });
        }

        return $data;
    }
}