<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Invite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class InviteAcceptanceController extends Controller
{
    public function showAcceptForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        if (!$token || !$email) {
            return redirect()->route('admin.login')
                ->withErrors(['invite' => 'Invalid invitation link.']);
        }

        $invite = Invite::where('token', $token)
            ->where('email', $email)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->first();

        if (!$invite) {
            return redirect()->route('admin.login')
                ->withErrors(['invite' => 'Invalid or expired invitation.']);
        }

        return view('agent.invite.accept', compact('invite'));
    }

    public function accept(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $invite = Invite::where('token', $request->token)
            ->where('email', $request->email)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->first();

        if (!$invite) {
            return back()->withErrors(['invite' => 'Invalid or expired invitation.']);
        }

        // Check if user already exists
        if (User::where('email', $request->email)->exists()) {
            return back()->withErrors(['email' => 'An account with this email already exists.']);
        }

        // Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false,
            'role' => 'agent',
        ]);

        // Mark invite as accepted
        $invite->markAsAccepted();

        return redirect()->route('admin.login')
            ->with('success', 'Account created successfully! You can now log in with your credentials.');
    }
}
