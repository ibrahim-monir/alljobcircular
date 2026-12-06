<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
class Job extends Model {
    use HasFactory;
    protected $fillable = [
        'employer_id', 'company_id', 'company_name', 'title', 'slug', 'category', 'subcategory', 'job_type', 'location', 'district', 'upazila',
        'salary', 'salary_min', 'salary_max', 'vacancies', 'education', 'experience',
        'description', 'responsibilities', 'requirements', 'benefits', 'application_method',
        'deadline', 'status', 'featured', 'scheduled_at', 'publication_notice_sent_at',
        'deadline_reminder_sent_at', 'urgent', 'verified', 'possible_duplicate', 'duplicate_of_job_id',
        'circular_no', 'application_start_at', 'deadline_time', 'apply_url', 'source_url',
        'circular_file_path', 'age_limit', 'application_fee', 'posts',
    ];
    protected function casts(): array { return [
        'deadline' => 'date',
        'featured' => 'boolean',
        'urgent' => 'boolean',
        'verified' => 'boolean',
        'possible_duplicate' => 'boolean',
        'scheduled_at' => 'datetime',
        'publication_notice_sent_at' => 'datetime',
        'deadline_reminder_sent_at' => 'datetime',
        'application_start_at' => 'datetime',
        'posts' => 'array',
    ]; }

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
        if ($this->status === 'expired') {
            return 'closed';
        }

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

    public function getCategoryLabelAttribute(): string
    {
        return $this->subcategory ? $this->category.' / '.$this->subcategory : $this->category;
    }

    public function getLocationLabelAttribute(): string
    {
        return collect([$this->location, $this->district, $this->upazila])
            ->filter()
            ->implode(', ');
    }

    protected static function booted(): void {
        static::creating(function ($job) { $job->slug = $job->slug ?: Str::slug($job->title.'-'.Str::random(6)); });
    }
    public function employer() { return $this->belongsTo(User::class, 'employer_id'); }
    public function applications() { return $this->hasMany(Application::class); }
    public function reports() { return $this->hasMany(JobReport::class); }
    public function scopePublished(Builder $query): Builder
    {
        $now = now();

        return $query->where('status', 'published')
            ->where(fn (Builder $query) => $query->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', $now))
            ->where(function (Builder $query) use ($now) {
                $query->whereDate('deadline', '>', $now->toDateString())
                    ->orWhere(function (Builder $query) use ($now) {
                        $query->whereDate('deadline', $now->toDateString())
                            ->where(fn (Builder $query) => $query
                                ->whereNull('deadline_time')
                                ->orWhereTime('deadline_time', '>=', $now->format('H:i:s')));
                    });
            });
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->status === 'published'
            && $this->application_status === 'open'
            && $this->deadline_at?->lte(now()->addDays(7));
    }
    public function scopeFilterAdminListing(Builder $query, array $filters): Builder
    {
        if (! empty($filters['q'])) {
            $term = '%'.$filters['q'].'%';
            $query->where(function (Builder $query) use ($term) {
                $query->where('title', 'like', $term)
                    ->orWhere('company_name', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('subcategory', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('district', 'like', $term)
                    ->orWhere('upazila', 'like', $term)
                    ->orWhere('circular_no', 'like', $term)
                    ->orWhereHas('employer', fn (Builder $employer) => $employer->where('name', 'like', $term));
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        foreach (['featured', 'possible_duplicate'] as $flag) {
            if (array_key_exists($flag, $filters)) {
                $query->where($flag, $filters[$flag]);
            }
        }

        return $query;
    }

    public function scopeFilterSearch(Builder $query, array $filters): Builder
    {
        if (! empty($filters['q'])) {
            $term = '%'.$filters['q'].'%';
            $query->where(function (Builder $query) use ($term) {
                foreach (['title', 'company_name', 'description', 'requirements', 'category', 'subcategory', 'location', 'district', 'upazila', 'circular_no', 'posts'] as $field) {
                    $query->orWhere($field, 'like', $term);
                }
            });
        }

        if (! empty($filters['company'])) {
            $term = '%'.$filters['company'].'%';
            $query->where(fn (Builder $query) => $query
                ->where('company_name', 'like', $term)
                ->orWhereHas('company', fn (Builder $company) => $company->where('name', 'like', $term)));
        }

        if (! empty($filters['location'])) {
            $term = '%'.$filters['location'].'%';
            $query->where(function (Builder $query) use ($term, $filters) {
                foreach (['location', 'district', 'upazila'] as $field) {
                    $query->orWhere($field, 'like', $term);
                }

                if (strcasecmp($filters['location'], 'Remote') === 0) {
                    $query->orWhere('job_type', 'Remote');
                }
            });
        }

        foreach (['category', 'subcategory'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        if (! empty($filters['type'])) {
            $query->where('job_type', $filters['type']);
        }

        if (! empty($filters['sector'])) {
            $type = $filters['sector'];
            $category = $type === 'government' ? 'Government' : 'Private';
            $query->where(fn (Builder $query) => $query
                ->whereHas('company', fn (Builder $company) => $company->where('type', $type))
                ->orWhere(fn (Builder $query) => $query->whereNull('company_id')->where('category', $category)));
        }

        foreach (['experience', 'education'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, 'like', '%'.$filters[$field].'%');
            }
        }

        if (isset($filters['min_salary']) || isset($filters['max_salary'])) {
            $query->where(fn (Builder $query) => $query->whereNotNull('salary_min')->orWhereNotNull('salary_max'));
        }

        if (isset($filters['min_salary'])) {
            $minimum = $filters['min_salary'];
            $query->where(fn (Builder $query) => $query
                ->whereNull('salary_max')
                ->orWhere('salary_max', '>=', $minimum));
        }

        if (isset($filters['max_salary'])) {
            $maximum = $filters['max_salary'];
            $query->where(fn (Builder $query) => $query
                ->whereNull('salary_min')
                ->orWhere('salary_min', '<=', $maximum));
        }

        if (! empty($filters['posted_within'])) {
            $query->where('created_at', '>=', now()->subDays((int) $filters['posted_within']));
        }

        if (! empty($filters['deadline_within'])) {
            $query->whereDate('deadline', '<=', now()->addDays((int) $filters['deadline_within']));
        }

        if (! empty($filters['deadline_from'])) {
            $query->whereDate('deadline', '>=', $filters['deadline_from']);
        }

        if (! empty($filters['deadline_to'])) {
            $query->whereDate('deadline', '<=', $filters['deadline_to']);
        }

        return $query;
    }

    /** Logo to show for this job: the company's own logo, else the employer's profile logo (never for government jobs). */
    public function displayLogoUrl(): ?string
    {
        if ($url = $this->company?->logoUrl()) {
            return $url;
        }
        $isGovt = $this->company?->isGovernment() || $this->category === 'Government';

        return ! $isGovt && $this->employer?->role === 'employer' && $this->employer?->company_logo_path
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

    public function duplicateOf()
    {
        return $this->belongsTo(self::class, 'duplicate_of_job_id');
    }
}
