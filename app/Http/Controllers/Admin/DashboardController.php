<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Level;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats
        $stats = [
            'categories' => Category::count(),
            'levels' => Level::count(),
            'questions' => Question::count(),
            'users' => User::where('role', 'user')->count(),
            'attempts' => QuizAttempt::where('status', 'completed')->count(),
            'in_progress' => QuizAttempt::where('status', 'in_progress')->count(),
        ];

        // Attempts last 7 days (completed)
        $attemptsByDay = QuizAttempt::select(
            DB::raw('DATE(completed_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('status', 'completed')
            ->where('completed_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Users registered last 7 days
        $usersByDay = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('role', 'user')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Build last 7 day labels (including empty days)
        $labels = [];
        $attemptsData = [];
        $usersData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('d M');
            $attemptsData[] = $attemptsByDay[$date] ?? 0;
            $usersData[] = $usersByDay[$date] ?? 0;
        }

        // Category-wise question distribution (doughnut)
        $categoryQuestions = Category::withCount([
            'levels as question_count' => function ($q) {
                $q->join('questions', 'levels.id', '=', 'questions.level_id')
                  ->where('questions.status', 1);
            }
        ])->get();

        // Actually count questions per category properly
        $categoryQuestions = Category::active()->get()->map(function ($cat) {
            $count = Question::whereHas('level', fn ($q) => $q->where('category_id', $cat->id))
                ->where('status', 1)
                ->count();
            return [
                'name' => $cat->localizedName(),
                'count' => $count,
            ];
        })->filter(fn ($c) => $c['count'] > 0)->values();

        // Pass vs Fail ratio
        $completedAttempts = QuizAttempt::where('status', 'completed')
            ->with('level')
            ->get();

        $passed = 0;
        $failed = 0;
        foreach ($completedAttempts as $attempt) {
            if (!$attempt->level) continue;
            $totalMarks = $attempt->level->total_marks;
            if ($totalMarks > 0) {
                $percent = ($attempt->score / $totalMarks) * 100;
                if ($percent >= $attempt->level->pass_mark) $passed++;
                else $failed++;
            }
        }

        // Recent attempts
        $recentAttempts = QuizAttempt::with(['user', 'level.category'])
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        // Top students (by total score)
        $topStudents = QuizAttempt::select(
            'user_id',
            DB::raw('SUM(score) as total_score'),
            DB::raw('COUNT(*) as attempt_count')
        )
            ->where('status', 'completed')
            ->groupBy('user_id')
            ->orderByDesc('total_score')
            ->limit(5)
            ->with('user')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'labels',
            'attemptsData',
            'usersData',
            'categoryQuestions',
            'passed',
            'failed',
            'recentAttempts',
            'topStudents'
        ));
    }
}