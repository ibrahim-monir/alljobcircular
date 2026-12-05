<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
class Job extends Model {
    use HasFactory;
    protected $fillable = [
        'employer_id', 'company_id', 'company_name', 'title', 'slug', 'category', 'job_type', 'location',
        'salary', 'salary_min', 'salary_max', 'vacancies', 'education', 'experience',
        'description', 'responsibilities', 'requirements', 'benefits', 'application_method',
        'deadline', 'status', 'featured',
        'circular_no', 'application_start_at', 'deadline_time', 'apply_url', 'source_url',
        'circular_file_path', 'age_limit', 'application_fee', 'posts',
    ];
    protected function casts(): array { return ['deadline'=>'date','featured'=>'boolean','application_start_at'=>'datetime','posts'=>'array']; }

    /** True when this listing carries official-circular details (government jobs and similar). */
    public function getIsCircularAttribute(): bool
    {
        return filled($this->circular_no) || filled($this->apply_url) || filled($this->circular_file_path) || ! empty($this->posts);
    }

    /** Deadline date, plus the time when one was given (e.g. "17 Jan 2027, 11:45 PM"). */
    public function getDeadlineLabelAttribute(): string
    {
        if (! $this->deadline) {
            return '';
        }
        $label = $this->deadline->translatedFormat('d M Y');
        if ($this->deadline_time) {
            $label .= ', '.\Illuminate\Support\Carbon::parse($this->deadline_time)->translatedFormat('h:i A');
        }

        return $label;
    }

    /** Exact closing moment: deadline date plus deadline time, or end of that day. */
    public function getDeadlineAtAttribute(): ?\Illuminate\Support\Carbon
    {
        if (! $this->deadline) {
            return null;
        }
        $at = $this->deadline->copy();

        return $this->deadline_time
            ? $at->setTimeFromTimeString($this->deadline_time)
            : $at->endOfDay();
    }

    /** 'upcoming' (not open yet), 'open' or 'closed'. */
    public function getApplicationStatusAttribute(): string
    {
        if ($this->deadline_at && $this->deadline_at->isPast()) {
            return 'closed';
        }

        return $this->application_start_at && $this->application_start_at->isFuture() ? 'upcoming' : 'open';
    }

    public function circularFileIsPdf(): bool
    {
        return str_ends_with(strtolower((string) $this->circular_file_path), '.pdf');
    }
    public function getSalaryLabelAttribute(): string
    {
        if ($this->salary) {
            return $this->salary;
        }

        if ($this->salary_min !== null && $this->salary_max !== null) {
            return '৳'.number_format((float) $this->salary_min).' - ৳'.number_format((float) $this->salary_max);
        }

        if ($this->salary_min !== null) {
            return '৳'.number_format((float) $this->salary_min).'+';
        }

        if ($this->salary_max !== null) {
            return __('Up to ৳:amount', ['amount' => number_format((float) $this->salary_max)]);
        }

        return __('Salary negotiable');
    }
    protected static function booted(): void {
        static::creating(function ($job) { $job->slug = $job->slug ?: Str::slug($job->title.'-'.Str::random(6)); });
    }
    public function employer() { return $this->belongsTo(User::class, 'employer_id'); }
    public function applications() { return $this->hasMany(Application::class); }
    public function scopePublished($query) { return $query->where('status','published')->whereDate('deadline','>=',now()->toDateString()); }

    /** Logo to show for this job: the company's own logo, else the Bangladesh Government seal for government jobs, else the employer's profile logo. */
    public function displayLogoUrl(): ?string
    {
        if ($url = $this->company?->logoUrl()) {
            return $url;
        }
        $isGovt = $this->company?->isGovernment() || $this->category === 'Government';

        if ($isGovt) {
            return is_file(public_path('images/bd-govt-logo.png')) ? asset('images/bd-govt-logo.png') : null;
        }

        return $this->employer?->role === 'employer' && $this->employer?->company_logo_path
            ? route('companies.logo', $this->employer)
            : null;
    }

    public function savedBy()
    {
        return $this->belongsToMany(User::class, 'saved_jobs')->withTimestamps();
    }

    public function updates()
    {
        return $this->hasMany(JobUpdate::class)->latest();
    }

    public function latestUpdate()
    {
        return $this->hasOne(JobUpdate::class)->latestOfMany();
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
