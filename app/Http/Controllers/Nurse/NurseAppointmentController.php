<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class NurseAppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('student')
            ->where('nurse_id', auth()->id())
            ->orderBy('scheduled_at')
            ->paginate(15);

        return view('nurse.appointments.index', compact('appointments'));
    }

    public function updateStatus(Request $request, Appointment $appointment)
{
    $validated = $request->validate([
        'status' => 'required|in:confirmed,rejected,completed,missed',
        'missed_reason' => 'nullable|string|max:255'
    ]);

    $appointment->status = $validated['status'];

    // If missed → require note
    if ($validated['status'] === 'missed') {
        if (empty($validated['missed_reason'])) {
            return back()->withErrors(['missed_reason' => 'Reason is required for missed appointments.']);
        }
        $appointment->missed_reason = $validated['missed_reason'];
    } else {
        $appointment->missed_reason = null; // reset if not missed
    }

    $appointment->save();

    return back()->with('success', 'Appointment updated successfully.');
}
}
