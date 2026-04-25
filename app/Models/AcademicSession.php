<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicSession extends Model
{
    // Important: Tell Laravel the exact table name we created in phpMyAdmin
    protected $table = 'academic_session';

    protected $fillable = [
        'name', 'academic_year', 'semester_number', 
        'start_date', 'end_date', 'is_active'
    ];

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'academic_session_id');
    }
}