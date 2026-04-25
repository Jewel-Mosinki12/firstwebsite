<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leave;
use App\Models\Assignment; 
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    /**
     * Show the form for creating a new leave request and display history.
     * This method now fetches assignments to satisfy sidebar/metrics requirements.
     */
    public function create()
    {
        $userId = Auth::id();

        // 1. Fetch Leaves for the history table
        $leaves = Leave::where('user_id', $userId)
                       ->orderBy('leave_date', 'desc')
                       ->get();

        // 2. Fetch Assignments so the "Assigned Duties" count doesn't break
        $assignments = Assignment::where('user_id', $userId)->get();

        // Sending both to the view
        return view('user.leave_request', compact('leaves', 'assignments'));
    }

    /**
     * Store a newly created leave request in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'leave_date' => 'required|date|after_or_equal:today',
            'reason'     => 'required|string|max:500',
        ]);

        // 2. Creation
        Leave::create([
            'user_id'    => Auth::id(), 
            'leave_date' => $request->leave_date,
            'reason'     => $request->reason,
            'status'     => 'pending', 
        ]);

        // 3. Response: Redirect back to the form
        return redirect()->route('leave.create')
                         ->with('success', 'Leave request submitted successfully to Admin!');
    }
}