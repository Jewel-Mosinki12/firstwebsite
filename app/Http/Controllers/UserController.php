<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\Leave;
use App\Models\Availability;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller 
{
    // Dashboard: Uses staff_id for filtering
    public function mySchedule()
    {
        $user = Auth::user();
        $assignments = Assignment::where('staff_id', $user->staff_id)
            ->where('is_draft', 0)
            ->get();
        $leaves = Leave::where('staff_id', $user->staff_id)->get();
        
        return view('user.dashboard', compact('assignments', 'leaves'));
    }

    // Admin: Registration with staff_id
    public function store(Request $request)
    {
        $request->validate(['staff_id' => 'required|unique:users', 'name' => 'required', 'role' => 'required']);
        
        User::create([
            'staff_id' => $request->staff_id,
            'name' => $request->name,
            'email' => $request->staff_id . '@ub.ac.bw', 
            'role' => $request->role,
            'password' => Hash::make($request->staff_id), 
        ]);
        return redirect()->route('admin.dashboard')->with('success', 'Staff registered.');
    }

    public function availabilityForm()
    {
        return view('user.availability'); 
    }

    // Storage: Uses staff_id column
    public function storeAvailability(Request $request)
{
    $request->validate([
        'days' => 'required|array', // Validates that multiple days are selected
        'start_time' => 'required',
        'end_time' => 'required|after:start_time',
        'type' => 'required'
    ]);

    try {
        $user = Auth::user();

        // 1. Clear previous entries using staff_id to avoid duplicates
        Availability::where('staff_id', $user->staff_id)->delete();

        // 2. Loop through selected days and save each to the database
        foreach ($request->days as $day) {
            Availability::create([
                'staff_id'   => $user->staff_id, // Uses staff_id instead of user_id
                'day'        => $day,
                'start_time' => $request->start_time,
                'end_time'   => $request->end_time,
                'type'       => $request->type
            ]);
        }

        return back()->with('success', 'Availability saved for ' . count($request->days) . ' days.');

    } catch (\Exception $e) {
        // Returns exact error if XAMPP or Database fails
        return back()->with('error', 'Database error: ' . $e->getMessage());
    }
}
}