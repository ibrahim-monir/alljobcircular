<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HiringInvitation extends Model
{
    protected $fillable = [
        'employer_id',
        'candidate_id',
        'message',
        'status',
        'responded_at',
    ];

    protected function casts(): array
    {
        return ['responded_at' => 'datetime'];
    }

    public function employer()
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }
}
