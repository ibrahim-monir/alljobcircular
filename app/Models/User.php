<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
class User extends Authenticatable implements MustVerifyEmailContract {
    use HasFactory, Notifiable, MustVerifyEmailTrait;

    public const AVAILABILITY = ['immediate', 'one_month', 'open', 'not_looking'];

    protected $attributes = ['is_active' => true];
    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'cv_path', 'is_active',
        'company_name', 'company_website', 'company_description', 'company_logo_path',
        'profile_photo_path', 'education', 'work_experience', 'skills',
        'is_profile_visible_to_employers',
        'is_profile_public',
        'headline', 'location', 'experience_years', 'availability',
    ];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean','is_profile_visible_to_employers'=>'boolean','is_profile_public'=>'boolean','experience_years'=>'integer']; }
    public function jobs() { return $this->hasMany(Job::class, 'employer_id'); }
    public function applications() { return $this->hasMany(Application::class, 'job_seeker_id'); }
    public function savedJobs() { return $this->belongsToMany(Job::class, 'saved_jobs')->withTimestamps(); }
    public function jobAlerts() { return $this->hasMany(JobAlert::class); }
    public function jobSearchHistories() { return $this->hasMany(JobSearchHistory::class); }
    public function jobViews() { return $this->hasMany(JobView::class); }
    public function jobReports() { return $this->hasMany(JobReport::class); }
    public function sentHiringInvitations() { return $this->hasMany(HiringInvitation::class, 'employer_id'); }
    public function receivedHiringInvitations() { return $this->hasMany(HiringInvitation::class, 'candidate_id'); }
    public function shortlistedCandidates() { return $this->belongsToMany(User::class, 'candidate_shortlists', 'employer_id', 'candidate_id')->withTimestamps(); }

    public function isVerifiedEmployer(): bool
    {
        return $this->role === 'employer' && $this->is_active && $this->email_verified_at;
    }

    public function skillList(): \Illuminate\Support\Collection
    {
        return collect(preg_split('/[,\n]+/', (string) $this->skills))->map(fn ($s) => trim($s))->filter()->unique()->values();
    }

    public function profileCompletionChecks(): array
    {
        return [
            __('Phone') => filled($this->phone),
            __('Profile photo') => filled($this->profile_photo_path),
            __('Professional headline') => filled($this->headline),
            __('Location') => filled($this->location),
            __('Education') => filled($this->education),
            __('Work experience') => filled($this->work_experience),
            __('Skills') => filled($this->skills),
            __('Total experience (years)') => $this->experience_years !== null,
            __('Availability') => filled($this->availability),
            __('CV or resume') => filled($this->cv_path)
                || (filled($this->education) && filled($this->work_experience) && filled($this->skills)),
        ];
    }

    public function getProfileCompletionPercentageAttribute(): int
    {
        $checks = $this->profileCompletionChecks();

        return (int) round(collect($checks)->filter()->count() / count($checks) * 100);
    }

    public static function availabilityLabel(?string $value): ?string
    {
        return match ($value) {
            'immediate' => __('Available immediately'),
            'one_month' => __('Available within a month'),
            'open' => __('Open to offers'),
            'not_looking' => __('Not looking right now'),
            default => null,
        };
    }
}