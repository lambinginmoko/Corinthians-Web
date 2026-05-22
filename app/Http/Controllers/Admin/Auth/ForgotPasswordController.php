<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    /**
     * Show the forgot password form.
     */
    public function showForgotPasswordForm()
    {
        return view('admin.auth.forgot-password');
    }

    /**
     * Handle forgot password request.
     */
    public function sendResetLink(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if email exists in users table
        $user = User::where('email', $request->email)->first();

        // If the email belongs to an invited agent, verify and redirect to reset form directly
        if ($user && (($user->role ?? null) === 'agent')) {
            $token = Str::random(64);

            // Store token in password_resets table
            \DB::table('password_resets')->updateOrInsert(
                ['email' => $request->email],
                [
                    'email' => $request->email,
                    'token' => Hash::make($token),
                    'created_at' => now()
                ]
            );

            // Redirect the agent straight to the reset form
            return redirect()->route('admin.reset-password', [
                'token' => $token,
                'email' => $request->email
            ])->with('status', 'Verified. Please set your new password.');
        }

        // For non-agents or unknown emails, show a generic confirmation to avoid disclosure
        return back()
            ->with('status', 'If this email exists in our system, a password reset link has been sent.');
    }

    /**
     * Show the reset password form.
     */
    public function showResetPasswordForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        if (!$token || !$email) {
            return redirect()->route('admin.forgot-password')
                ->withErrors(['email' => 'Invalid reset link.']);
        }

        // Verify token exists and is not expired (60 minutes)
        $passwordReset = \DB::table('password_resets')
            ->where('email', $email)
            ->where('created_at', '>', now()->subMinutes(60))
            ->first();

        if (!$passwordReset || !Hash::check($token, $passwordReset->token)) {
            return redirect()->route('admin.forgot-password')
                ->withErrors(['email' => 'Invalid or expired reset link.']);
        }

        return view('admin.auth.reset-password', compact('token', 'email'));
    }

    /**
     * Handle password reset.
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // Verify token exists and is not expired
        $passwordReset = \DB::table('password_resets')
            ->where('email', $request->email)
            ->where('created_at', '>', now()->subMinutes(60))
            ->first();

        if (!$passwordReset || !Hash::check($request->token, $passwordReset->token)) {
            return back()
                ->withErrors(['email' => 'Invalid or expired reset link.'])
                ->withInput();
        }

        // Find user and update password
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()
                ->withErrors(['email' => 'User not found.'])
                ->withInput();
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Delete the used reset token
        \DB::table('password_resets')
            ->where('email', $request->email)
            ->delete();

        return redirect()->route('admin.login')
            ->with('success', 'Password reset successfully! Please log in with your new password.');
    }
}
