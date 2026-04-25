<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ResetPasswordController extends Controller
{
    /**
     * Display the existing change-password.blade.php page.
     */
    public function showChangeForm()
    {
        return view('auth.change-password'); 
    }

    /**
     * Update the user's password and redirect based on role.
     */
    public function update(Request $request) 
    {
        // 1. Validation
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        // 2. Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The current password (Staff ID) is incorrect.']);
        }

        // 3. Save new password
        $user->password = Hash::make($request->new_password);
        $user->save();

        // 4. Refresh session
        Auth::login($user);

        // 5. ROLE-BASED REDIRECT
        $role = strtolower($user->role); 

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('status', 'Password updated. Admin Access Granted.');
        } 

        // Targets both 'ta' and 'demo' roles
        if ($role === 'ta' || $role === 'demo') {
            return redirect()->route('user.dashboard')
                ->with('status', 'Password updated. Welcome to your TA Portal.');
        }

        // Fallback for any other roles
        return redirect('/')->with('status', 'Password updated successfully.');
    }
}