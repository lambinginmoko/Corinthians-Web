<?php

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ViewingConfirmed extends Notification
{
    use Queueable;

    public $inquiry;

    public function __construct(Inquiry $inquiry)
    {
        $this->inquiry = $inquiry;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $propertyName = $this->inquiry->property->house_model_name . ' in ' . $this->inquiry->property->subdivision_name;
        $scheduledTime = $this->inquiry->scheduled_at ? $this->inquiry->scheduled_at->format('F j, Y \a\t g:i A') : 'To be determined';
        
        return (new MailMessage)
                    ->subject('Your Property Viewing Has Been Confirmed')
                    ->view('emails.viewing-confirmed', [
                        'inquiry' => $this->inquiry,
                        'propertyName' => $propertyName,
                        'scheduledTime' => $scheduledTime,
                        'confirmMessage' => $this->inquiry->confirm_message,
                    ]);
    }
}