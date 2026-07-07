<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployerProfile extends Model
{
    protected $fillable = ['user_id', 'company_name', 'logo_path', 'about'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}