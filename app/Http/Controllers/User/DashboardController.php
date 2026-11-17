<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Level;
use App\Models\QuizAttempt;
use App\Models\UserLevelProgress;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Stats
        $totalAttempts = QuizAttempt::where('user_id', $user->id)
            ->where('status', 'completed')->count();
        $levelsUnlocked = UserLevelProgress::where('user_id', $user->id)
            ->where('is_unlocked', 1)->count();
        $totalLevels = Level::where('status', 1)->count();
        $bestScore = QuizAttempt::where('user_id', $user->id)
            ->where('status', 'completed')->max('score') ?? 0;

        // Recent attempts
        $recentAttempts = QuizAttempt::with('level.category')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit(5)->get();

        // In-progress attempt
        $inProgress = QuizAttempt::with('level.category')
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->latest()->first();

        // Category quick-links with progress
        $categories = Category::active()->ordered()->get();
        $categoryProgress = $categories->map(function ($cat) use ($user) {
            $totalLevels = $cat->levels()->where('status', 1)->count();
            $unlocked = UserLevelProgress::where('user_id', $user->id)
                ->whereIn('level_id', $cat->levels()->pluck('id'))
                ->where('is_unlocked', 1)->count();
            $percent = $totalLevels > 0 ? round(($unlocked / $totalLevels) * 100) : 0;

            return (object) [
                'category' => $cat,
                'total_levels' => $totalLevels,
                'unlocked' => $unlocked,
                'percent' => $percent,
            ];
        });

        return view('user.dashboard', compact(
            'totalAttempts', 'levelsUnlocked', 'totalLevels',
            'bestScore', 'recentAttempts', 'inProgress', 'categoryProgress'
        ));
    }
}