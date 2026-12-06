<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobSearchHistory extends Model
{
    protected $fillable = ['user_id', 'context', 'filters', 'query_hash', 'searched_at'];

    public static function rememberForUser(User $user, array $filters, string $context = 'active'): void
    {
        if (! collect($filters)->except('sort')->contains(fn ($value) => filled($value))) {
            return;
        }

        $filters = array_filter($filters, fn ($value) => $value !== null && $value !== '');
        ksort($filters);
        $user->jobSearchHistories()->updateOrCreate(
            [
                'context' => $context,
                'query_hash' => hash('sha256', $context.':'.json_encode($filters, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
            ],
            ['filters' => $filters, 'searched_at' => now()],
        );

        $recentIds = $user->jobSearchHistories()->latest('searched_at')->orderByDesc('id')->limit(10)->pluck('id');
        $user->jobSearchHistories()->whereNotIn('id', $recentIds)->delete();
    }

    protected function casts(): array
    {
        return [
            'filters' => 'array',
            'searched_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
