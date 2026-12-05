<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobUpdate extends Model
{
    /** Kinds of follow-up notices a circular can get, in the order they usually happen. */
    public const TYPES = [
        'admit_card' => 'Admit card',
        'seat_plan' => 'Seat plan',
        'exam_date' => 'Exam date',
        'result' => 'Result',
        'viva' => 'Viva',
        'final_result' => 'Final result',
        'notice' => 'Notice',
    ];

    protected $fillable = ['job_id', 'type', 'title', 'event_date', 'link', 'file_path', 'body', 'created_by'];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function typeLabel(): string
    {
        return __(self::TYPES[$this->type] ?? 'Notice');
    }

    /** Tailwind classes for the type badge. */
    public function badgeClass(): string
    {
        return match ($this->type) {
            'admit_card', 'seat_plan' => 'bg-sky-50 text-sky-800 ring-sky-600/20',
            'exam_date', 'viva' => 'bg-amber-50 text-amber-800 ring-amber-600/20',
            'result', 'final_result' => 'bg-emerald-50 text-emerald-800 ring-emerald-600/20',
            default => 'bg-slate-100 text-slate-700 ring-slate-500/20',
        };
    }
}
