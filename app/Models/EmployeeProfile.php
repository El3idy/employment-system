<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeProfile extends Model
{
    protected $fillable = ['user_id', 'photo_path', 'cv_path', 'bio'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}