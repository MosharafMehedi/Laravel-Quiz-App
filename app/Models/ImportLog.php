<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'import_source_id',
        'triggered_by',
        'user_id',
        'status',
        'categories_created',
        'categories_skipped',
        'levels_created',
        'levels_skipped',
        'questions_created',
        'questions_skipped',
        'error_message',
        'duration_seconds',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'categories_created' => 'integer',
            'categories_skipped' => 'integer',
            'levels_created' => 'integer',
            'levels_skipped' => 'integer',
            'questions_created' => 'integer',
            'questions_skipped' => 'integer',
            'duration_seconds' => 'integer',
        ];
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(ImportSource::class, 'import_source_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}