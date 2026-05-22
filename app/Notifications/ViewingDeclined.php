<?php

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ViewingDeclined extends Notification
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
        
        return (new MailMessage)
                    ->subject('Your Property Viewing Request Status')
                    ->view('emails.viewing-declined', [
                        'inquiry' => $this->inquiry,
                        'propertyName' => $propertyName
                    ]);
    }
}