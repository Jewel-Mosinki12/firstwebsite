<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PasswordChangeController extends Controller 
{
    // 1. Shows the beautiful UI you created
    public function showChangeForm()
    {
        return view('auth.change-password');
       
    }

    // 2. Handles the actual database update (The missing method!)
    public function updatePassword(Request $request)
    {
        // Validate the input
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Check if the "Current Password" matches what's in the DB
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided current password does not match our records.']);
        }

        // Update the password and save
        $user->password = Hash::make($request->new_password);
        $user->save();

        // Send them to their dashboard now that they are secure
        return redirect()->route('dashboard')->with('status', 'Password updated successfully!');
    }
}