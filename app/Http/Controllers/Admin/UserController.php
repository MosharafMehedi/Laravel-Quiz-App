<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Level;
use App\Models\User;
use App\Models\UserLevelProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->withCount('quizAttempts')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
            'status' => 'required|boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        // Assign Spatie role
        $user->assignRole($validated['role']);

        // If general user, unlock all Level 1
        if ($user->role === UserRole::User) {
            $firstLevels = Level::where('serial', 1)->where('status', 1)->get();
            foreach ($firstLevels as $level) {
                UserLevelProgress::firstOrCreate(
                    ['user_id' => $user->id, 'level_id' => $level->id],
                    [
                        'is_unlocked' => 1,
                        'unlocked_by' => 'auto',
                        'unlocked_at' => now(),
                    ]
                );
            }
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $user->load(['quizAttempts.level.category']);

        $attempts = $user->quizAttempts()
            ->with('level.category')
            ->orderByDesc('id')
            ->paginate(10);

        $progress = UserLevelProgress::with('level.category')
            ->where('user_id', $user->id)
            ->get()
            ->groupBy(fn ($p) => $p->level->category->name_en ?? 'Unknown');

        $categories = Category::active()->orderBy('serial')->get();

        return view('admin.users.show', compact('user', 'attempts', 'progress', 'categories'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
            'status' => 'required|boolean',
        ]);

        // Password দেওয়া হলে update, নাহয় skip
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Prevent self-demotion (নিজেকে user বানানো) or self-ban
        if ($user->id === auth()->id()) {
            if ($validated['role'] !== 'admin') {
                return back()->withInput()
                    ->with('error', 'You cannot change your own role.');
            }
            if (!$validated['status']) {
                return back()->withInput()
                    ->with('error', 'You cannot ban yourself.');
            }
        }

        $oldRole = $user->role->value;

        $user->update($validated);

        // Sync Spatie role if changed
        if ($oldRole !== $validated['role']) {
            $user->syncRoles([$validated['role']]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot change status of an admin.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot change your own status.');
        }

        $user->update(['status' => !$user->status]);

        return back()->with('success', 'User status updated: ' . ($user->status ? 'Active' : 'Banned'));
    }

    public function manualUnlock(Request $request, User $user)
    {
        $validated = $request->validate([
            'level_id' => 'required|exists:levels,id',
        ]);

        $progress = UserLevelProgress::firstOrCreate(
            ['user_id' => $user->id, 'level_id' => $validated['level_id']],
            ['is_unlocked' => 0]
        );

        $progress->update([
            'is_unlocked' => 1,
            'unlocked_by' => 'admin',
            'unlocked_at' => now(),
        ]);

        $level = Level::find($validated['level_id']);

        return back()->with('success', 'Level unlocked: ' . ($level->name_en ?? ''));
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot delete an admin account. Demote first.');
        }

        if ($user->quizAttempts()->count() > 0) {
            return back()->with('error', 'Cannot delete: this user has quiz attempts.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}