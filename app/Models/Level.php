<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name_bn',
        'name_en',
        'serial',
        'pass_mark',
        'duration_minutes',
        'total_marks',
        'negative_marking_enabled',
        'negative_marks_per_wrong',
        'unlock_type',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'negative_marking_enabled' => 'boolean',
            'negative_marks_per_wrong' => 'decimal:2',
            'pass_mark' => 'integer',
            'duration_minutes' => 'integer',
            'serial' => 'integer',
            'total_marks' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(UserLevelProgress::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeForCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('serial');
    }

    public function localizedName(): string
    {
        $field = app()->getLocale() === 'bn' ? 'name_bn' : 'name_en';
        return $this->{$field} ?? $this->name_en ?? '';
    }

    public function isFirstLevel(): bool
    {
        return $this->serial == 1;
    }

    public function isUnlockedFor(User $user): bool
    {
        if ($this->isFirstLevel()) {
            return true;
        }

        return UserLevelProgress::where('user_id', $user->id)
            ->where('level_id', $this->id)
            ->where('is_unlocked', 1)
            ->exists();
    }

    public function nextLevel(): ?Level
    {
        return Level::where('category_id', $this->category_id)
            ->where('serial', '>', $this->serial)
            ->orderBy('serial')
            ->first();
    }
}