<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
class User extends Authenticatable implements MustVerifyEmailContract {
    use HasFactory, Notifiable, MustVerifyEmailTrait;
    protected $attributes = ['is_active' => true];
    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'cv_path', 'is_active',
        'company_name', 'company_website', 'company_description', 'company_logo_path',
        'profile_photo_path', 'education', 'work_experience', 'skills',
        'is_profile_visible_to_employers',
        'is_profile_public',
    ];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean','is_profile_visible_to_employers'=>'boolean','is_profile_public'=>'boolean']; }
    public function jobs() { return $this->hasMany(Job::class, 'employer_id'); }
    public function applications() { return $this->hasMany(Application::class, 'job_seeker_id'); }
    public function savedJobs() { return $this->belongsToMany(Job::class, 'saved_jobs')->withTimestamps(); }
    public function sentHiringInvitations() { return $this->hasMany(HiringInvitation::class, 'employer_id'); }
    public function receivedHiringInvitations() { return $this->hasMany(HiringInvitation::class, 'candidate_id'); }
}
