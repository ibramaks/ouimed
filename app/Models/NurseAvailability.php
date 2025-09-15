<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class NurseAvailability extends Model
{
    protected $fillable = [
        'nurse_id', 'date', 'start_time', 'end_time', 'off_duty'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function nurse() {
        return $this->belongsTo(User::class, 'nurse_id');
    }

    // Generate 30-minute slots inside the availability window
    public function slots(): array {
        if ($this->off_duty) return [];
        $start = Carbon::parse($this->date->toDateString().' '.$this->start_time);
        $end   = Carbon::parse($this->date->toDateString().' '.$this->end_time);
        $slots = [];
        while ($start->lt($end)) {
            $slots[] = $start->copy();
            $start->addMinutes(30);
        }
        return $slots;
    }

    // User model
public function nurseAvailabilities()
{
    return $this->hasMany(NurseAvailability::class, 'nurse_id');
}


}
