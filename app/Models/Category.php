<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_bn',
        'name_en',
        'slug',
        'icon',
        'description_bn',
        'description_en',
        'serial',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'serial' => 'integer',
        ];
    }

    public function levels(): HasMany
    {
        return $this->hasMany(Level::class)->orderBy('serial');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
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

    public function localizedDescription(): string
    {
        $field = app()->getLocale() === 'bn' ? 'description_bn' : 'description_en';
        return $this->{$field} ?? $this->description_en ?? '';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}