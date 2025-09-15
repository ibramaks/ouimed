<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AppointmentBooked extends Notification
{
    use Queueable;

    public function __construct(public Appointment $appointment) {}

    public function via($notifiable) { return ['mail']; }

    public function toMail($notifiable) {
        return (new MailMessage)
            ->subject('Appointment Booked')
            ->line('Your appointment has been booked.')
            ->line('Date/Time: '.$this->appointment->scheduled_at->format('Y-m-d H:i'))
            ->line('Nurse: '.$this->appointment->nurse->name)
            ->action('View', url('/student/appointments'))
            ->line('Thank you.');
    }
}
