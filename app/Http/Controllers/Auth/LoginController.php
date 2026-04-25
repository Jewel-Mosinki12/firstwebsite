<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle the login request.
     */
    public function login(Request $request)
    {
        // 1. Validate that the user entered a Staff ID and Password
        $request->validate([
            'staff_id' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Attempt to log the user in using staff_id as the username
        $credentials = [
            'staff_id' => $request->staff_id,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3. Redirect based on role (Admin vs TA)
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/my-dashboard');
        }

        // 4. If login fails, send them back with an error
        return back()->withErrors([
            'staff_id' => 'The provided credentials do not match our records.',
        ])->onlyInput('staff_id');
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}