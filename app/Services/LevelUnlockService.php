<?php

namespace App\Services;

use App\Models\Level;
use App\Models\User;
use App\Models\UserLevelProgress;

class LevelUnlockService
{
    public function unlockFirstLevels(User $user): void
    {
        $firstLevels = Level::where('serial', 1)
            ->where('status', 1)
            ->get();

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

    public function unlockNextLevel(User $user, Level $currentLevel): void
    {
        $nextLevel = $currentLevel->nextLevel();
        if (!$nextLevel) {
            return;
        }

        UserLevelProgress::firstOrCreate(
            ['user_id' => $user->id, 'level_id' => $nextLevel->id],
            [
                'is_unlocked' => 1,
                'unlocked_by' => 'auto',
                'unlocked_at' => now(),
            ]
        );
    }
}