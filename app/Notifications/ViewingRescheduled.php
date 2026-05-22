<?php

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ViewingRescheduled extends Notification
{
    use Queueable;

    public $inquiry;
    public $newTime;

    public function __construct(Inquiry $inquiry)
    {
        $this->inquiry = $inquiry;
        $this->newTime = $inquiry->scheduled_at;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $propertyName = $this->inquiry->property->house_model_name . ' in ' . $this->inquiry->property->subdivision_name;
        
        return (new MailMessage)
                    ->subject('Your Property Viewing Has Been Rescheduled')
                    ->view('emails.viewing-rescheduled', [
                        'inquiry' => $this->inquiry,
                        'propertyName' => $propertyName,
                        'newTime' => $this->newTime,
                        'rescheduleMessage' => $this->inquiry->reschedule_message,
                    ]);
    }
}