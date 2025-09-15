<?php

// inside schedule(Schedule $schedule)
$schedule->command('appointments:send-reminders')->dailyAt('07:00');
$schedule->command('appointments:send-reminders')->dailyAt('19:00');