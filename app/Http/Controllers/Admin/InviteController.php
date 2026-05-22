<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invite;
use App\Models\User;
use App\Notifications\AgentInvite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class InviteController extends Controller
{
    public function index()
    {
        $invites = Invite::with('inviter')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.invites.index', compact('invites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'unique:users,email'],
        ]);

        // Check if there's already a pending invite for this email
        $existingInvite = Invite::where('email', $request->email)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->first();

        if ($existingInvite) {
            return back()->withErrors(['email' => 'A pending invitation already exists for this email.']);
        }

        // Create new invite
        $invite = Invite::create([
            'email' => $request->email,
            'token' => Str::random(64),
            'expires_at' => now()->addDays(7), // 7 days expiration
            'invited_by' => auth('web')->id(),
        ]);

        // Send email notification
        try {
            Notification::route('mail', $invite->email)
                ->notify(new AgentInvite($invite));
        } catch (\Throwable $e) {
            \Log::error('Failed to send agent invite: ' . $e->getMessage());
            $invite->delete();
            return back()->withErrors(['email' => 'Failed to send invitation email. Please try again.']);
        }

        return back()->with('success', 'Invitation sent successfully!');
    }

    public function resend(Invite $invite)
    {
        if ($invite->status !== 'pending' || $invite->isExpired()) {
            return back()->withErrors(['invite' => 'Cannot resend this invitation.']);
        }

        // Update expiration to 7 days from now
        $invite->update(['expires_at' => now()->addDays(7)]);

        try {
            Notification::route('mail', $invite->email)
                ->notify(new AgentInvite($invite));
        } catch (\Throwable $e) {
            \Log::error('Failed to resend agent invite: ' . $e->getMessage());
            return back()->withErrors(['invite' => 'Failed to resend invitation email.']);
        }

        return back()->with('success', 'Invitation resent successfully!');
    }

    public function revoke(Invite $invite)
    {
        if ($invite->status === 'accepted') {
            return back()->withErrors(['invite' => 'Cannot revoke an accepted invitation.']);
        }

        // Remove the invitation entirely when revoked
        $invite->delete();

        return back()->with('success', 'Invitation revoked successfully!');
    }
}


