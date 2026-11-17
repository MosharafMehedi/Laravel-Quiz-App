<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\UserLevelProgress;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::active()->ordered()->get();

        // Count of unlocked levels per category for current user
        $user = auth()->user();
        $unlockedCounts = UserLevelProgress::where('user_id', $user->id)
            ->where('is_unlocked', 1)
            ->with('level')
            ->get()
            ->groupBy(fn ($p) => $p->level->category_id)
            ->map(fn ($group) => $group->count());

        return view('user.categories.index', compact('categories', 'unlockedCounts'));
    }

    public function show(Category $category)
    {
        if (!$category->status) {
            abort(404);
        }

        $user = auth()->user();

        $levels = $category->levels()->active()->ordered()->get();

        // Fetch progress records keyed by level_id
        $progress = UserLevelProgress::where('user_id', $user->id)
            ->whereIn('level_id', $levels->pluck('id'))
            ->get()
            ->keyBy('level_id');

        // Build level status map
        $levelData = $levels->map(function ($level) use ($progress, $user) {
            $p = $progress->get($level->id);
            $isFirst = $level->serial == 1;
            $isUnlocked = $isFirst || ($p && $p->is_unlocked);

            $attempts = \App\Models\QuizAttempt::where('user_id', $user->id)
                ->where('level_id', $level->id)
                ->where('status', 'completed')
                ->get();

            $bestScore = $attempts->max('score') ?? 0;
            $isCompleted = $attempts->isNotEmpty()
                && $bestScore >= ($level->total_marks * $level->pass_mark / 100);

            return (object) [
                'level' => $level,
                'is_unlocked' => $isUnlocked,
                'is_completed' => $isCompleted,
                'best_score' => $bestScore,
                'attempt_count' => $attempts->count(),
                'total_marks' => $level->total_marks,
            ];
        });

        return view('user.categories.show', compact('category', 'levelData'));
    }
}