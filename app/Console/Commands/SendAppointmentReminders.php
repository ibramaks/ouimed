<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use App\Notifications\AppointmentReminder;
use Illuminate\Support\Carbon;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:send-reminders';
    protected $description = 'Send reminders for appointments happening tomorrow';

    public function handle(): int
    {
        $from = Carbon::tomorrow()->startOfDay();
        $to   = Carbon::tomorrow()->endOfDay();

        Appointment::whereIn('status', ['pending','confirmed'])
            ->between($from, $to)
            ->with('student')
            ->chunk(200, function($chunk) {
                foreach ($chunk as $appt) {
                    $appt->student->notify(new AppointmentReminder($appt));
                }
            });

        $this->info('Reminders sent (if any).');
        return self::SUCCESS;
    }
}
