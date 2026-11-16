<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Application extends Model {
    protected $fillable = ['job_id','job_seeker_id','cover_letter','status'];
    public function job() { return $this->belongsTo(Job::class); }
    public function candidate() { return $this->belongsTo(User::class, 'job_seeker_id'); }
}
