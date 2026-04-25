<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        // 1. Validate the input fields from your login form
        $request->validate([
            'staff_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // 2. Manually define credentials to use staff_id instead of email
        $credentials = [
            'staff_id' => $request->staff_id,
            'password' => $request->password,
        ];

        // 3. Attempt login
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // 4. Redirect based on the role defined in your users table
            // We use strtolower just in case 'Admin' or 'admin' varies in DB
            $role = strtolower(Auth::user()->role);

            return $role === 'admin' 
                ? redirect()->intended(route('admin.dashboard')) 
                : redirect()->intended(route('user.dashboard'));
        }

        // 5. Fail if credentials don't match (The error you were seeing)
        return back()->withErrors([
            'staff_id' => __('auth.failed'),
        ])->onlyInput('staff_id');
    }

    /**
     * Destroy an authenticated session (Logout).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}