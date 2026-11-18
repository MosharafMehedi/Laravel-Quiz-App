<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\UserLevelProgress;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::active()->ordered()->get();
        $user = auth()->user();

        $data = $categories->map(function ($cat) use ($user) {
            $unlocked = UserLevelProgress::where('user_id', $user->id)
                ->whereIn('level_id', $cat->levels()->pluck('id'))
                ->where('is_unlocked', 1)
                ->count();

            return [
                'id' => $cat->id,
                'name' => $cat->localizedName(),
                'name_bn' => $cat->name_bn,
                'name_en' => $cat->name_en,
                'slug' => $cat->slug,
                'icon' => $cat->icon,
                'description' => $cat->localizedDescription(),
                'total_levels' => $cat->levels()->where('status', 1)->count(),
                'unlocked_levels' => $unlocked,
            ];
        });

        return response()->json(['success' => true, 'data' => $data]);
    }

    public function show(Category $category)
    {
        if (!$category->status) {
            return response()->json(['success' => false, 'message' => 'Category not found.'], 404);
        }

        $user = auth()->user();
        $levels = $category->levels()->active()->ordered()->get();

        $progress = UserLevelProgress::where('user_id', $user->id)
            ->whereIn('level_id', $levels->pluck('id'))
            ->get()->keyBy('level_id');

        $levelData = $levels->map(function ($level) use ($progress, $user) {
            $p = $progress->get($level->id);
            $isUnlocked = $level->serial == 1 || ($p && $p->is_unlocked);

            $attempts = \App\Models\QuizAttempt::where('user_id', $user->id)
                ->where('level_id', $level->id)
                ->where('status', 'completed')
                ->get();
            $bestScore = $attempts->max('score') ?? 0;
            $isCompleted = $bestScore >= ($level->total_marks * $level->pass_mark / 100);

            return [
                'id' => $level->id,
                'name' => $level->localizedName(),
                'serial' => $level->serial,
                'pass_mark' => $level->pass_mark,
                'duration_minutes' => $level->duration_minutes,
                'total_marks' => $level->total_marks,
                'question_count' => $level->questions()->where('status', 1)->count(),
                'negative_marking' => $level->negative_marking_enabled,
                'is_unlocked' => $isUnlocked,
                'is_completed' => $isCompleted,
                'best_score' => $bestScore,
                'attempt_count' => $attempts->count(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $category->id,
                'name' => $category->localizedName(),
                'slug' => $category->slug,
                'icon' => $category->icon,
                'levels' => $levelData,
            ],
        ]);
    }
}