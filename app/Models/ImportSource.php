<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImportSource extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'base_url',
        'endpoint',
        'method',
        'api_key',
        'extra_headers',
        'status',
        'last_synced_at',
        'last_status',
    ];

    protected function casts(): array
    {
        return [
            'api_key' => 'encrypted',
            'extra_headers' => 'array',
            'status' => 'boolean',
            'last_synced_at' => 'datetime',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ImportLog::class, 'import_source_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function fullUrl(): string
    {
        return rtrim($this->base_url, '/') . '/' . ltrim($this->endpoint, '/');
    }
}