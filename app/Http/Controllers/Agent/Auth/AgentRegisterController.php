<?php

namespace App\Http\Controllers\Agent\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AgentRegistrationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AgentRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('agent.auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $verificationCode = strtoupper(Str::random(6));

        // Cache pending registration for 5 minutes
        $cacheKey = 'agent_register:' . strtolower($request->email);
        Cache::put($cacheKey, [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'code' => $verificationCode,
        ], now()->addMinutes(5));

        // Send email with the verification code to the admin email address
        $adminEmail = config('mail.from.address');
        if ($adminEmail) {
            try {
                Notification::route('mail', $adminEmail)
                    ->notify(new AgentRegistrationCode(
                        subject: 'Agent Account Verification Code',
                        agentName: $request->name,
                        agentEmail: $request->email,
                        code: $verificationCode
                    ));
            } catch (\Throwable $e) {
                \Log::error('Failed to send agent registration code: ' . $e->getMessage());
            }
        }

        return redirect()->route('agent.verify.form')
            ->with('status', 'Enter the verification code given by your admin to complete your account.');
    }

    public function showVerifyForm()
    {
        return view('agent.auth.verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'string', 'max:10'],
        ]);

        $pending = Cache::get('agent_register:' . strtolower($request->email));
        if (!$pending) {
            return back()->withErrors(['email' => 'No pending registration for this email or it expired.'])->withInput();
        }

        if (!hash_equals($pending['code'], trim($request->code))) {
            return back()->withErrors(['code' => 'Invalid verification code.'])->withInput();
        }

        // Create user now
        User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'password' => $pending['password'],
            'is_admin' => false,
        ]);
        Cache::forget('agent_register:' . strtolower($request->email));

        return redirect()->route('admin.login')->with('success', 'Agent account created. You can now log in.');
    }
}


