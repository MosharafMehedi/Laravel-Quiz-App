<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name_bn', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $categories = $query->orderBy('serial')->paginate(10)->withQueryString();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_bn' => 'nullable|string|max:255',
            'name_en' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'icon' => 'nullable|string|max:255',
            'description_bn' => 'nullable|string',
            'description_en' => 'nullable|string',
            'serial' => 'required|integer|min:0',
            'status' => 'required|boolean',
        ]);

        // Fallback: name_bn empty হলে name_en use হবে
        $validated['name_bn'] = $validated['name_bn'] ?: $validated['name_en'];
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name_en']);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name_bn' => 'nullable|string|max:255',
            'name_en' => 'required|string|max:255',
            'slug' => [
                'nullable', 'string', 'max:255',
                Rule::unique('categories', 'slug')->ignore($category->id),
            ],
            'icon' => 'nullable|string|max:255',
            'description_bn' => 'nullable|string',
            'description_en' => 'nullable|string',
            'serial' => 'required|integer|min:0',
            'status' => 'required|boolean',
        ]);

        $validated['name_bn'] = $validated['name_bn'] ?: $validated['name_en'];
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name_en']);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->levels()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Cannot delete: This category has levels.');
        }
        $category->delete();
        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}