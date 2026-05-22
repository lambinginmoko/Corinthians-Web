<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // For authentication
use Illuminate\Support\Facades\Session; // For flashing messages
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm(Request $request)
{
    // Check if the user is logged in and has admin/agent role
    if (Auth::guard('web')->check() && in_array((Auth::guard('web')->user()->role ?? null), ['admin', 'agent'], true)) {
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    // If not logged in or not an admin, show the login form
    return view('admin.auth.login');
}


    /**
     * Handle an admin login request.
     */
    public function login(Request $request)
    {
        // Validate login credentials
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to log in the user
        if (Auth::guard('web')->attempt($credentials)) {
            $user = Auth::guard('web')->user();
            $userRole = $user->role ?? null;
            
            // Check if the authenticated user has admin/agent role
            if (in_array($userRole, ['admin', 'agent'], true)) {
                $request->session()->regenerate(); // Regenerate session for security
                return redirect()->intended(route('admin.dashboard')); // Redirect to intended URL or dashboard
            } else {
                Log::warning('Non-admin attempted admin login.', [
                    'user_id' => $user->id ?? null,
                    'role' => $userRole,
                    'email' => $user->email ?? $request->input('email'),
                    'ip' => $request->ip(),
                ]);

                // If not an admin, log out and redirect back with error
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Unauthorized access.',
                ])->onlyInput('email');
            }
        }

        // If authentication fails, redirect back with error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Log the admin out of the application.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout(); // Log out the currently authenticated user

        $request->session()->invalidate(); // Invalidate the session
        $request->session()->regenerateToken(); // Regenerate CSRF token

        return redirect()->route('admin.login')->with('success', 'You have been logged out.');
    }
}