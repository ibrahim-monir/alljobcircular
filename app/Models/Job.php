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
    ];
    protected function casts(): array { return ['deadline'=>'date','featured'=>'boolean']; }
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

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
