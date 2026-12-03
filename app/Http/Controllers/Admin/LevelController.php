<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LevelController extends Controller
{
    public function index(Request $request)
    {
        $query = Level::with('category');

        if ($request->filled('category_id')) $query->where('category_id', $request->category_id);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('name_bn', 'like', "%{$s}%")->orWhere('name_en', 'like', "%{$s}%"));
        }
        if ($request->filled('status')) $query->where('status', $request->status);

        $levels = $query->orderBy('category_id')->orderBy('serial')->paginate(15)->withQueryString();
        $categories = Category::orderBy('serial')->get();

        return view('admin.levels.index', compact('levels', 'categories'));
    }

    public function create(Request $request)
    {
        $categories = Category::active()->orderBy('serial')->get();
        $selectedCategory = $request->category_id;
        return view('admin.levels.create', compact('categories', 'selectedCategory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name_bn' => 'nullable|string|max:255',
            'name_en' => 'required|string|max:255',
            'serial' => [
                'required', 'integer', 'min:1',
                Rule::unique('levels', 'serial')->where(fn ($q) => $q->where('category_id', $request->category_id)),
            ],
            'pass_mark' => 'required|integer|min:0|max:100',
            'duration_minutes' => 'required|integer|min:1',
            'total_marks' => 'nullable|integer|min:0',
            'negative_marking_enabled' => 'required|boolean',
            'negative_marks_per_wrong' => 'nullable|numeric|min:0|max:100',
            'unlock_type' => 'required|in:auto,manual',
            'status' => 'required|boolean',
        ]);

        $validated['name_bn'] = $validated['name_bn'] ?: $validated['name_en'];
        if (!$validated['negative_marking_enabled']) $validated['negative_marks_per_wrong'] = 0;
        $validated['total_marks'] = $validated['total_marks'] ?? 0;

        Level::create($validated);

        return redirect()->route('admin.levels.index')->with('success', 'Level created successfully.');
    }

    public function edit(Level $level)
    {
        $categories = Category::active()->orderBy('serial')->get();
        return view('admin.levels.edit', compact('level', 'categories'));
    }

    public function update(Request $request, Level $level)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name_bn' => 'nullable|string|max:255',
            'name_en' => 'required|string|max:255',
            'serial' => [
                'required', 'integer', 'min:1',
                Rule::unique('levels', 'serial')
                    ->where(fn ($q) => $q->where('category_id', $request->category_id))
                    ->ignore($level->id),
            ],
            'pass_mark' => 'required|integer|min:0|max:100',
            'duration_minutes' => 'required|integer|min:1',
            'total_marks' => 'nullable|integer|min:0',
            'negative_marking_enabled' => 'required|boolean',
            'negative_marks_per_wrong' => 'nullable|numeric|min:0|max:100',
            'unlock_type' => 'required|in:auto,manual',
            'status' => 'required|boolean',
        ]);

        $validated['name_bn'] = $validated['name_bn'] ?: $validated['name_en'];
        if (!$validated['negative_marking_enabled']) $validated['negative_marks_per_wrong'] = 0;
        $validated['total_marks'] = $validated['total_marks'] ?? 0;

        $level->update($validated);

        return redirect()->route('admin.levels.index')->with('success', 'Level updated successfully.');
    }

    public function destroy(Level $level)
    {
        if ($level->attempts()->count() > 0) {
            return redirect()->route('admin.levels.index')
                ->with('error', 'Cannot delete: This level has attempts.');
        }
        $level->delete();
        return redirect()->route('admin.levels.index')->with('success', 'Level deleted successfully.');
    }
}