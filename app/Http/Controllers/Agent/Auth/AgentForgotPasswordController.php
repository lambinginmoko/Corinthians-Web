<?php

namespace App\Http\Controllers\Agent\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AgentRegistrationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AgentForgotPasswordController extends Controller
{
    public function showForgotPasswordForm()
    {
        return view('agent.auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::where('email', $request->email)
            ->where('is_agent', true)
            ->first();

        if (!$user) {
            return back()
                ->withErrors(['email' => 'This email is not associated with an agent account.'])
                ->withInput();
        }

        // Step 1: send admin verification code
        $verificationCode = strtoupper(Str::random(6));
        $cacheKey = 'agent_reset_request:' . strtolower($request->email);
        Cache::put($cacheKey, [
            'email' => $request->email,
            'code' => $verificationCode,
        ], now()->addMinutes(5));

        $adminEmail = config('mail.from.address');
        if ($adminEmail) {
            try {
                Notification::route('mail', $adminEmail)
                    ->notify(new AgentRegistrationCode(
                        subject: 'Agent Password Reset Verification Code',
                        agentName: $user->name,
                        agentEmail: $user->email,
                        code: $verificationCode
                    ));
            } catch (\Throwable $e) {
                \Log::error('Failed to send agent reset verification code: ' . $e->getMessage());
            }
        }

        return redirect()->route('agent.reset-verify.form')
            ->with('status', 'Ask your admin for the verification code to proceed with password reset.');
    }

    public function showResetPasswordForm(Request $request)
    {
        return view('agent.auth.reset-verify');
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', 'exists:users,email'],
            'code' => ['required', 'string', 'max:10'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $pending = Cache::get('agent_reset_request:' . strtolower($request->email));
        if (!$pending || !hash_equals($pending['code'], trim($request->code))) {
            return back()->withErrors(['code' => 'Invalid or expired verification code.'])->withInput();
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'User not found.'])->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);
        Cache::forget('agent_reset_request:' . strtolower($request->email));

        return redirect()->route('admin.login')->with('success', 'Password reset successfully! Please log in with your new password.');
    }
}


