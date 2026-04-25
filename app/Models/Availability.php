<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    // This allows these specific columns to receive data from your form
    protected $fillable = ['staff_id', 'day', 'start_time', 'end_time', 'type'];
}