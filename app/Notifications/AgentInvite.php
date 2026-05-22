<?php

namespace App\Notifications;

use App\Models\Invite;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AgentInvite extends Notification
{
    use Queueable;

    public function __construct(public Invite $invite)
    {
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $acceptUrl = route('agent.invite.accept', [
            'token' => $this->invite->token,
            'email' => $this->invite->email,
        ]);

        return (new MailMessage)
            ->subject('You\'re Invited to Join as an Agent')
            ->view('emails.agent-invite', [
                'invite' => $this->invite,
                'acceptUrl' => $acceptUrl,
                'expiresAt' => $this->invite->expires_at->format('F j, Y \a\t g:i A'),
            ]);
    }
}
