<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    // The 'Mass Assignment' protection (The Immune System)
    // Only these columns can be filled by the user
    protected $fillable = [
        'staff_id',
        'start_date',
        'end_date',
        'reason',
        'status',
    ];

    /**
     * Relationship: A Leave belongs to one User (The Receptor)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'staff_id', 'staff_id');
    }
}