<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NurseAvailabilityRequest extends FormRequest
{
    public function rules(): array
    {
        return [
        'nurse_id'   => 'Nurse',
        'date'       => 'Shift date',
        'start_time' => 'Start time',
        'end_time'   => 'End time',
    ];
    }

    public function attributes(): array
    {
        return [
            'nurse_id'   => 'Nurse',
            'date'       => 'Shift date',
            'start_time' => 'Start time',
            'end_time'   => 'End time',
        ];
    }

    public function messages(): array
    {
        return [
            'end_time.after' => 'The end time must be later than the start time.',
        ];
    }
}
