<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Ensure session_id is included so you can link assignments to specific labs.
     */
    protected $fillable = [
        'staff_id',
        'academic_session_id',
        'module_code',
        'module_id',
        'category',
        'duration',
        'venue',
        'start_time',
        'end_time',
        'day_of_week',
        'status',
        'is_draft',
    ];
    

    /**
     * Relationship: The Staff Member (User) receiving the assignment.
     * CRITICAL: We link 'user_id' in this table to 'staff_id' in the users table.
     */
    public function user() {
    return $this->belongsTo(User::class, 'staff_id', 'staff_id');
}

    /**
     * Relationship: The specific Lab or Lecture session.
     * This allows you to access $assignment->session->venue in your Blade templates.
     */
    /**
 * Linking the assignment to the specific academic session slot.
 */
public function academicSession()
{
    
    return $this->belongsTo(AcademicSession::class, 'academic_session_id');
}

    /**
     * Relationship: The Module being assigned.
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function labSession() {
    // This connects your 'module_code' column to the LabSession table
    return $this->belongsTo(LabSession::class, 'module_code', 'module_code');
}

}