<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabSession extends Model
{
    use HasFactory;

    // We tell Laravel exactly which table to look at
    protected $table = 'lab_sessions';

    // These are the columns the automation is allowed to read/write
    protected $fillable = [
        'module_code',
        'academic_session_id',
        'type',
        'day',
        'start_time',
        'duration',
        'location'
    ];

    /**
     * Relationship: A lab session belongs to one academic semester
     */
    public function academicSession()
    {
        return $this->belongsTo(AcademicSession::class);
    }

    /**
     * Relationship: One lab session can have many assignments (TAs assigned)
     */
    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'module_code', 'module_code');
    }
}