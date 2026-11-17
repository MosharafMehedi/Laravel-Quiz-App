<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Level;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::with(['level.category', 'options']);

        if ($request->filled('category_id')) {
            $query->whereHas('level', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('level_id')) {
            $query->where('level_id', $request->level_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('question_bn', 'like', "%{$search}%")
                  ->orWhere('question_en', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $questions = $query->orderByDesc('id')->paginate(15)->withQueryString();

        $categories = Category::orderBy('serial')->get();
        $levels = $request->filled('category_id')
            ? Level::where('category_id', $request->category_id)->orderBy('serial')->get()
            : collect();

        return view('admin.questions.index', compact('questions', 'categories', 'levels'));
    }

    public function create(Request $request)
    {
        $categories = Category::active()->orderBy('serial')->get();
        $selectedCategory = $request->category_id;
        $selectedLevel = $request->level_id;
        $levels = $selectedCategory
            ? Level::where('category_id', $selectedCategory)->orderBy('serial')->get()
            : collect();

        return view('admin.questions.create', compact('categories', 'levels', 'selectedCategory', 'selectedLevel'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'level_id' => 'required|exists:levels,id',
            'question_bn' => 'required|string',
            'question_en' => 'required|string',
            'marks' => 'required|numeric|min:0.01',
            'status' => 'required|boolean',
            'options' => 'required|array|min:2|max:6',
            'options.*.option_bn' => 'required|string|max:500',
            'options.*.option_en' => 'required|string|max:500',
            'correct_index' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $question = Question::create([
                'level_id' => $validated['level_id'],
                'question_bn' => $validated['question_bn'],
                'question_en' => $validated['question_en'],
                'type' => 'mcq',
                'marks' => $validated['marks'],
                'status' => $validated['status'],
            ]);

            foreach ($validated['options'] as $index => $opt) {
                $question->options()->create([
                    'option_bn' => $opt['option_bn'],
                    'option_en' => $opt['option_en'],
                    'is_correct' => $index == $validated['correct_index'],
                ]);
            }

            $this->syncLevelTotalMarks($question->level_id);
        });

        return redirect()->route('admin.questions.index')
            ->with('success', 'Question created successfully.');
    }

    public function edit(Question $question)
    {
        $question->load('options', 'level.category');
        $categories = Category::active()->orderBy('serial')->get();
        $levels = Level::where('category_id', $question->level->category_id)
            ->orderBy('serial')->get();

        return view('admin.questions.edit', compact('question', 'categories', 'levels'));
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'level_id' => 'required|exists:levels,id',
            'question_bn' => 'required|string',
            'question_en' => 'required|string',
            'marks' => 'required|numeric|min:0.01',
            'status' => 'required|boolean',
            'options' => 'required|array|min:2|max:6',
            'options.*.option_bn' => 'required|string|max:500',
            'options.*.option_en' => 'required|string|max:500',
            'correct_index' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($validated, $question) {
            $oldLevelId = $question->level_id;

            $question->update([
                'level_id' => $validated['level_id'],
                'question_bn' => $validated['question_bn'],
                'question_en' => $validated['question_en'],
                'marks' => $validated['marks'],
                'status' => $validated['status'],
            ]);

            // Delete old options and re-create
            $question->options()->delete();

            foreach ($validated['options'] as $index => $opt) {
                $question->options()->create([
                    'option_bn' => $opt['option_bn'],
                    'option_en' => $opt['option_en'],
                    'is_correct' => $index == $validated['correct_index'],
                ]);
            }

            $this->syncLevelTotalMarks($question->level_id);
            if ($oldLevelId != $validated['level_id']) {
                $this->syncLevelTotalMarks($oldLevelId);
            }
        });

        return redirect()->route('admin.questions.index')
            ->with('success', 'Question updated successfully.');
    }

    public function destroy(Question $question)
    {
        $levelId = $question->level_id;

        $hasAnswers = \App\Models\AttemptAnswer::where('question_id', $question->id)->exists();
        if ($hasAnswers) {
            return redirect()->route('admin.questions.index')
                ->with('error', 'Cannot delete: This question has been answered by students.');
        }

        $question->delete();

        $this->syncLevelTotalMarks($levelId);

        return redirect()->route('admin.questions.index')
            ->with('success', 'Question deleted successfully.');
    }

    /**
     * Update level's total_marks = sum of active questions' marks
     */
    private function syncLevelTotalMarks($levelId): void
    {
        $total = Question::where('level_id', $levelId)
            ->where('status', 1)
            ->sum('marks');

        Level::where('id', $levelId)->update(['total_marks' => $total]);
    }
}