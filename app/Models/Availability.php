<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    // These columns are written by the availability form.
    protected $fillable = ['user_id', 'day', 'start_time', 'end_time', 'type'];
}