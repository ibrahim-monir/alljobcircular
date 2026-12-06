<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobAlert extends Model
{
    protected $fillable = ['keywords', 'category', 'location', 'criteria_hash'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
