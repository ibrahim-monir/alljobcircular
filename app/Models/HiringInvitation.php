<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HiringInvitation extends Model
{
    public const INTERVIEW_TYPES = ['online', 'in_person', 'phone'];

    protected $fillable = [
        'employer_id',
        'candidate_id',
        'job_id',
        'message',
        'interview_type',
        'interview_at',
        'interview_location',
        'status',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'responded_at' => 'datetime',
            'interview_at' => 'datetime',
        ];
    }

    public function employer()
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function isInterview(): bool
    {
        return $this->interview_at !== null || $this->interview_type !== null;
    }

    public function interviewTypeLabel(): ?string
    {
        return match ($this->interview_type) {
            'online' => __('Online'),
            'in_person' => __('In person'),
            'phone' => __('Phone call'),
            default => null,
        };
    }

    public function locationIsLink(): bool
    {
        return (bool) filter_var($this->interview_location, FILTER_VALIDATE_URL);
    }
}
