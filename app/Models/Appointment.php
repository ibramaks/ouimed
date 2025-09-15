<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Appointment extends Model
{
    protected $fillable = [
        'student_id', 'nurse_id', 'scheduled_at', 'status', 'notes' ,'emergency'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function student() {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function nurse() {
        return $this->belongsTo(User::class, 'nurse_id');
    }

    // scopes
    public function scopeUpcoming(Builder $q) {
        return $q->where('scheduled_at', '>=', now())->orderBy('scheduled_at');
    }

    public function scopeBetween(Builder $q, $from, $to) {
        return $q->whereBetween('scheduled_at', [$from, $to]);
    }
}
