<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\QuizAttempt;
use App\Models\UserLevelProgress;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    public function start(Level $level)
    {
        if (!$level->status) {
            abort(404);
        }

        $user = auth()->user();

        // Check if user has unlocked this level
        if (!$level->isUnlockedFor($user)) {
            return redirect()->route('user.categories.show', $level->category)
                ->with('error', 'This level is locked. Complete previous levels first.');
        }

        // If there is an in-progress attempt, resume it
        $existingAttempt = QuizAttempt::where('user_id', $user->id)
            ->where('level_id', $level->id)
            ->where('status', 'in_progress')
            ->first();

        if ($existingAttempt) {
            if ($existingAttempt->isExpired()) {
                // Expire it
                $existingAttempt->update([
                    'status' => 'expired',
                    'completed_at' => now(),
                ]);
            } else {
                return redirect()->route('user.attempts.show', $existingAttempt);
            }
        }

        // Check if questions exist
        $questionCount = $level->questions()->where('status', 1)->count();
        if ($questionCount === 0) {
            return redirect()->route('user.categories.show', $level->category)
                ->with('error', 'This level has no questions yet. Please come back later.');
        }

        // Show start page (instructions)
        return view('user.levels.start', compact('level', 'questionCount'));
    }

    public function begin(Level $level)
    {
        $user = auth()->user();

        if (!$level->isUnlockedFor($user)) {
            return redirect()->route('user.categories.show', $level->category)
                ->with('error', 'This level is locked.');
        }

        // Recheck in-progress
        $existing = QuizAttempt::where('user_id', $user->id)
            ->where('level_id', $level->id)
            ->where('status', 'in_progress')
            ->first();

        if ($existing && !$existing->isExpired()) {
            return redirect()->route('user.attempts.show', $existing);
        }

        $questions = $level->questions()->where('status', 1)->get();
        if ($questions->isEmpty()) {
            return redirect()->route('user.categories.show', $level->category)
                ->with('error', 'This level has no active questions.');
        }

        // Create new attempt
        $attempt = QuizAttempt::create([
            'user_id' => $user->id,
            'level_id' => $level->id,
            'total_questions' => $questions->count(),
            'started_at' => now(),
            'status' => 'in_progress',
        ]);

        return redirect()->route('user.attempts.show', $attempt);
    }
}