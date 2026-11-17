<?php

namespace App\Models;

use App\Enums\AttemptStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'level_id',
        'total_questions',
        'correct_count',
        'wrong_count',
        'skipped_count',
        'score',
        'duration_taken',
        'started_at',
        'completed_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'score' => 'decimal:2',
            'status' => AttemptStatus::class,
            'total_questions' => 'integer',
            'correct_count' => 'integer',
            'wrong_count' => 'integer',
            'skipped_count' => 'integer',
            'duration_taken' => 'integer',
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

    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class, 'attempt_id');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', AttemptStatus::InProgress->value);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', AttemptStatus::Completed->value);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function isExpired(): bool
    {
        if (!$this->started_at || !$this->level) {
            return false;
        }

        $endTime = $this->started_at->copy()->addMinutes($this->level->duration_minutes);
        return now()->greaterThan($endTime);
    }

    public function remainingSeconds(): int
    {
        if (!$this->started_at || !$this->level) {
            return 0;
        }

        $endTime = $this->started_at->copy()->addMinutes($this->level->duration_minutes);
        $remaining = now()->diffInSeconds($endTime, false);
        return max(0, (int) $remaining);
    }

    public function percentage(): float
    {
        $totalMarks = $this->level?->total_marks ?? 0;
        if ($totalMarks <= 0) {
            return 0;
        }
        return round(((float) $this->score / $totalMarks) * 100, 2);
    }

    public function isPassed(): bool
    {
        if (!$this->level) {
            return false;
        }
        return $this->percentage() >= $this->level->pass_mark;
    }
}