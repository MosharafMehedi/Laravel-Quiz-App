<?php

namespace App\Http\Controllers\Api;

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
                ->get()->keyBy('level_id');

            $rows = $levels->map(function ($lvl) use ($user, $progress) {
                $p = $progress->get($lvl->id);
                $attempts = QuizAttempt::where('user_id', $user->id)
                    ->where('level_id', $lvl->id)
                    ->where('status', 'completed')
                    ->get();
                $best = (float) ($attempts->max('score') ?? 0);
                $pct = $lvl->total_marks > 0 ? round(($best / $lvl->total_marks) * 100, 2) : 0;

                return [
                    'level_id' => $lvl->id,
                    'name' => $lvl->localizedName(),
                    'serial' => $lvl->serial,
                    'is_unlocked' => $lvl->serial == 1 || ($p && $p->is_unlocked),
                    'best_score' => $best,
                    'total_marks' => $lvl->total_marks,
                    'percent' => $pct,
                    'passed' => $pct >= $lvl->pass_mark,
                    'attempt_count' => $attempts->count(),
                ];
            });

            return [
                'category_id' => $cat->id,
                'category_name' => $cat->localizedName(),
                'levels' => $rows,
            ];
        });

        return response()->json(['success' => true, 'data' => $data]);
    }
}