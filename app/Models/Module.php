<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'module_name',
        'module_code',
        'user_id', // This is the foreign key for your TAs and Demonstrators
    ];

    /**
     * A Module belongs to a specific User (TA or Demonstrator).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /**
 * A module can have multiple lab or lecture sessions.
 */
public function sessions()
{
    return $this->hasMany(AcademicSession::class, 'module_id');
}
}