<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\QuizAttempt;
use App\Models\UserLevelProgress;

class ProgressController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $categories = Category::active()->ordered()->get();

        $data = $categories->map(function ($cat) use ($user) {
            $levels = $cat->levels()->where('status', 1)->orderBy('serial')->get();

            $progress = UserLevelProgress::where('user_id', $user->id)
                ->whereIn('level_id', $levels->pluck('id'))
                ->get()
                ->keyBy('level_id');

            $levelRows = $levels->map(function ($level) use ($user, $progress) {
                $p = $progress->get($level->id);
                $attempts = QuizAttempt::where('user_id', $user->id)
                    ->where('level_id', $level->id)
                    ->where('status', 'completed')
                    ->get();
                $best = $attempts->max('score') ?? 0;
                $percent = $level->total_marks > 0 ? round(($best / $level->total_marks) * 100) : 0;
                $passed = $percent >= $level->pass_mark;

                return (object) [
                    'level' => $level,
                    'is_unlocked' => $level->serial == 1 || ($p && $p->is_unlocked),
                    'attempt_count' => $attempts->count(),
                    'best_score' => $best,
                    'total_marks' => $level->total_marks,
                    'percent' => $percent,
                    'passed' => $passed,
                ];
            });

            return (object) [
                'category' => $cat,
                'levels' => $levelRows,
            ];
        });

        return view('user.progress', compact('data'));
    }
}