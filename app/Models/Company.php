<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'user_id', 'created_by', 'name', 'type', 'phone', 'email', 'website', 'address', 'description',
    ];

    public const TYPES = ['private', 'government'];

    protected $hidden = ['otp_hash'];

    protected function casts(): array
    {
        return [
            'phone_verified_at' => 'datetime',
            'otp_expires_at' => 'datetime',
            'otp_sent_at' => 'datetime',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    public function isVerified(): bool
    {
        return ! is_null($this->phone_verified_at);
    }

    public function logoUrl(): ?string
    {
        return $this->logo_path
            ? route('company-logos.show', ['company' => $this, 'v' => $this->updated_at?->timestamp])
            : null;
    }

    public function isGovernment(): bool
    {
        return $this->type === 'government';
    }

    public function scopeManageableBy(Builder $query, ?User $user): Builder
    {
        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        return $user->role === 'admin' ? $query : $query->where('user_id', $user->id);
    }

    public function scopeSelectableFor(Builder $query, ?User $user): Builder
    {
        return $query->manageableBy($user)->whereNotNull('phone_verified_at');
    }

    public function canBeManagedBy(?User $user): bool
    {
        return $user && ($user->role === 'admin' || (int) $this->user_id === (int) $user->id);
    }

    /** Normalize a Bangladeshi mobile number to 01XXXXXXXXX, or null if invalid. */
    public static function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (str_starts_with($digits, '88')) {
            $digits = substr($digits, 2);
        }

        return preg_match('/^01[3-9]\d{8}$/', $digits) ? $digits : null;
    }

    public function maskedPhone(): string
    {
        if (! $this->phone) {
            return '—';
        }

        return substr($this->phone, 0, 3).'*****'.substr($this->phone, -3);
    }
}
