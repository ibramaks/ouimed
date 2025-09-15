<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class EndTimeAfterStartTime implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $start = request()->input('start_time');
        $end   = $value;

        if (strtotime($end) <= strtotime($start)) {
            $fail('The end time must be later than the start time.');
        }
    }
}
