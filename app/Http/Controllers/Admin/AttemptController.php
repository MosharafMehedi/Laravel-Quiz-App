<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Level;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    public function index(Request $request)
    {
        $query = QuizAttempt::with(['user', 'level.category']);

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('category_id')) {
            $query->whereHas('level', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('level_id')) {
            $query->where('level_id', $request->level_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from')) {
            $query->whereDate('started_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('started_at', '<=', $request->to);
        }

        $attempts = $query->orderByDesc('id')->paginate(20)->withQueryString();

        $categories = Category::orderBy('serial')->get();
        $levels = $request->filled('category_id')
            ? Level::where('category_id', $request->category_id)->orderBy('serial')->get()
            : collect();

        return view('admin.attempts.index', compact('attempts', 'categories', 'levels'));
    }

    public function show(QuizAttempt $attempt)
    {
        $attempt->load(['user', 'level.category', 'answers.question.options', 'answers.option']);

        return view('admin.attempts.show', compact('attempt'));
    }
}