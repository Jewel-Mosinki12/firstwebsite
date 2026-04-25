<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LabSession;

class LabSessionController extends Controller
{
    public function store(Request $request)
{
    // 1. Validate the input from your form
    $request->validate([
        'start_time' => 'required',
        'end_time' => 'required',
        // ... other fields
    ]);

    // 2. Convert the time strings into "carbon" objects (built-in Laravel tool)
    $start = \Carbon\Carbon::parse($request->start_time);
    $end = \Carbon\Carbon::parse($request->end_time);

    // 3. Calculate the difference in hours
    $duration = $start->diffInHours($end);

    // 4. Save to the database
    LabSession::create([
        'module_code' => $request->module_code,
        'start_time'  => $request->start_time,
        'duration'    => $duration, // This is the calculated value!
        'location'    => $request->location,
        'type'        => $request->type,
        'day'         => $request->day,
        'academic_session_id' => $request->academic_session_id,
    ]);

    return redirect()->back()->with('success', 'Lab Session added with a ' . $duration . ' hour duration.');
}
    public function create()
{
    // Fetch all sessions so the admin can choose one in the form
    $academicSessions = \App\Models\AcademicSession::all(); 
    
    return view('admin.labs.create', compact('academicSessions'));
}
}