<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'level_id',
        'question_bn',
        'question_en',
        'type',
        'marks',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'marks' => 'decimal:2',
        ];
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(Option::class);
    }

    public function correctOption(): HasOne
    {
        return $this->hasOne(Option::class)->where('is_correct', 1);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function localizedQuestion(): string
    {
        $field = app()->getLocale() === 'bn' ? 'question_bn' : 'question_en';
        return $this->{$field} ?? $this->question_en ?? '';
    }
}