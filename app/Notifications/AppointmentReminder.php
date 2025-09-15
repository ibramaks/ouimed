<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AppointmentReminder extends Notification
{
    use Queueable;

    public function __construct(public Appointment $appointment) {}

    public function via($notifiable) { return ['mail']; }

    public function toMail($notifiable) {
        return (new MailMessage)
            ->subject('Appointment Reminder')
            ->line('You have an upcoming appointment.')
            ->line('Date/Time: '.$this->appointment->scheduled_at->format('Y-m-d H:i'))
            ->action('View', url('/student/appointments'))
            ->line('Please be on time.');
    }
}
