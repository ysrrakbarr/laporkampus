<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['maintenance_user_id', 'name', 'description'];

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function maintenanceUser()
    {
        return $this->belongsTo(User::class, 'maintenance_user_id');
    }
}
