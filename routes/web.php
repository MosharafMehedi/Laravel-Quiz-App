<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Language switch
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['bn', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
    ->name('dashboard');

    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)
        ->except(['show']);
    Route::resource('levels', \App\Http\Controllers\Admin\LevelController::class)
        ->except(['show']);
    Route::resource('questions', \App\Http\Controllers\Admin\QuestionController::class)
        ->except(['show']);

    // AJAX: get levels by category
    Route::get('levels-by-category/{categoryId}', function ($categoryId) {
        return \App\Models\Level::where('category_id', $categoryId)
            ->orderBy('serial')
            ->get(['id', 'name_bn', 'name_en', 'serial']);
    })->name('levels.byCategory');

    // Users
    Route::get('users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('users.create');
    Route::post('users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::get('users/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::post('users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggleStatus');
    Route::post('users/{user}/manual-unlock', [\App\Http\Controllers\Admin\UserController::class, 'manualUnlock'])->name('users.manualUnlock');

    Route::get('attempts', [\App\Http\Controllers\Admin\AttemptController::class, 'index'])->name('attempts.index');
    Route::get('attempts/{attempt}', [\App\Http\Controllers\Admin\AttemptController::class, 'show'])->name('attempts.show');

    Route::resource('import-sources', \App\Http\Controllers\Admin\ImportSourceController::class)
        ->except(['show']);
    Route::post('import-sources/{importSource}/run', [\App\Http\Controllers\Admin\ImportSourceController::class, 'run'])
        ->name('import-sources.run');

    Route::get('import-logs', [\App\Http\Controllers\Admin\ImportLogController::class, 'index'])
        ->name('import-logs.index');
    Route::get('import-logs/{importLog}', [\App\Http\Controllers\Admin\ImportLogController::class, 'show'])
        ->name('import-logs.show');
});

// User routes
Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/categories', [\App\Http\Controllers\User\CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{category:slug}', [\App\Http\Controllers\User\CategoryController::class, 'show'])->name('categories.show');

    // Levels
    Route::get('/levels/{level}/start', [\App\Http\Controllers\User\LevelController::class, 'start'])->name('levels.start');
    Route::post('/levels/{level}/begin', [\App\Http\Controllers\User\LevelController::class, 'begin'])->name('levels.begin');

    // Attempts
    Route::get('/attempts', [\App\Http\Controllers\User\AttemptController::class, 'index'])->name('attempts.index');
    Route::get('/attempts/{attempt}', [\App\Http\Controllers\User\AttemptController::class, 'show'])->name('attempts.show');
    Route::post('/attempts/{attempt}/submit', [\App\Http\Controllers\User\AttemptController::class, 'submit'])->name('attempts.submit');
    Route::get('/attempts/{attempt}/result', [\App\Http\Controllers\User\AttemptController::class, 'result'])->name('attempts.result');
    // Progress
    Route::get('/progress', [\App\Http\Controllers\User\ProgressController::class, 'index'])->name('progress');
});

// Profile routes (Breeze default)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
