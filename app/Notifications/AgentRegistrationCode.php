<?php

namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AgentRegistrationCode extends Notification
{
    use Queueable;

    public function __construct(
        public string $subject,
        public string $agentName,
        public string $agentEmail,
        public string $code
    ) {}

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject($this->subject)
            ->view('emails.agent-registration-code', [
                'agentName' => $this->agentName,
                'agentEmail' => $this->agentEmail,
                'code' => $this->code,
            ]);
    }
}


