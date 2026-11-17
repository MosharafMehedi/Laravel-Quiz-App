<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLevelProgress extends Model
{
    use HasFactory;

    protected $table = 'user_level_progress';

    protected $fillable = [
        'user_id',
        'level_id',
        'is_unlocked',
        'unlocked_by',
        'unlocked_at',
        'best_score',
        'attempt_count',
    ];

    protected function casts(): array
    {
        return [
            'is_unlocked' => 'boolean',
            'best_score' => 'decimal:2',
            'unlocked_at' => 'datetime',
            'attempt_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function scopeUnlocked($query)
    {
        return $query->where('is_unlocked', 1);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function unlock(string $unlockedBy = 'auto'): void
    {
        $this->update([
            'is_unlocked' => 1,
            'unlocked_by' => $unlockedBy,
            'unlocked_at' => now(),
        ]);
    }

    public function updateBestScore(float $score): void
    {
        if ($score > (float) $this->best_score) {
            $this->update(['best_score' => $score]);
        }
    }
}