<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'staff_id';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'staff_id', 
        'name', 
        'email', 
        'password', 
        'role',
        'max_hours', // ADDED THIS
        'cs_hours_completed', 
        'ict_hours_completed', 
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | MODEL EVENTS (The "Intelligent" Part)
    |--------------------------------------------------------------------------
    */
    protected static function booted()
    {
        static::creating(function ($user) {
            // Check role case-insensitively to set correct hour cap
            if (strtolower($user->role) === 'demonstrator') {
                $user->max_hours = 13;
            } else {
                $user->max_hours = 10;
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES & HELPERS
    |--------------------------------------------------------------------------
    */
    public function scopeRole(Builder $query, $role): Builder
    {
        return $query->where('role', $role);
    }

    public function isAdmin(): bool
    {
        return strtolower($this->role) === 'admin';
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'staff_id', 'staff_id');
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(Availability::class, 'staff_id', 'staff_id');
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(Leave::class, 'staff_id', 'staff_id');
    }
    public function username()
 {
    return 'staff_id';
 }
}