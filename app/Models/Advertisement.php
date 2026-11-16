<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    public const PLACEMENTS = [
        'home_top' => 'Homepage top',
        'home_inline' => 'Homepage content',
        'jobs_inline' => 'Jobs listing',
    ];

    protected $fillable = [
        'title',
        'target_url',
        'image_path',
        'alt_text',
        'placement',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function scopeActiveAt(Builder $query, string $placement): Builder
    {
        return $query->where('placement', $placement)
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }
}
