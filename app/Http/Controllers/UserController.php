<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\Leave;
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
            ->with('labSession')
            ->where('is_draft', 0)
            ->get();
        $leaves = Leave::where('staff_id', $user->staff_id)->get();
        
        return view('user.dashboard', compact('assignments', 'leaves'));
    }

    // Admin Action: Registration with staff_id
    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|unique:users', 
            'name' => 'required', 
            'role' => 'required'
        ]);
        
        User::create([
            'staff_id' => $request->staff_id,
            'name' => $request->name,
            'email' => $request->staff_id . '@ub.ac.bw', 
            'role' => $request->role,
            'password' => Hash::make($request->staff_id), 
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Staff registered.');
    }
}