<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NurseAvailability;
use App\Models\User;
use Illuminate\Support\Carbon;

class AvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $nurse = User::role('nurse')->first();
        if (!$nurse) return;

        $date = Carbon::today()->addDay(); // tomorrow
        NurseAvailability::firstOrCreate([
            'nurse_id' => $nurse->id,
            'date' => $date->toDateString(),
            'start_time' => '09:00',
            'end_time' => '17:00',
        ], ['off_duty'=>false]);
    }
}
