<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = [
        'email',
        'is_active',
        'subscribed_at',
        'confirmed_at',
        'confirmation_token_hash',
        'confirmation_expires_at',
        'unsubscribed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'subscribed_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'confirmation_expires_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
        ];
    }

    public function scopeConfirmedActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereNotNull('confirmed_at')
            ->whereNull('unsubscribed_at');
    }
}
