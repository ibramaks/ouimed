<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\NurseAvailability;
use App\Models\User;
use App\Notifications\AppointmentBooked;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class StudentAppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('nurse')
            ->where('student_id', auth()->id())
            ->orderByDesc('scheduled_at')
            ->paginate(10);

        return view('student.appointments.index', compact('appointments'));
    }

    public function create(Request $request)
{
    // Optional filters
    $date = $request->input('date');     // If student picked a date
    $nurseId = $request->input('nurse_id');

    // Always load all nurses
    $nurses = User::role('nurse')->orderBy('name')->get();

    // Fetch ALL future availabilities, not just today
    $availabilities = NurseAvailability::whereDate('date', '>=', now()->toDateString())
        ->when($date, fn($q) => $q->whereDate('date', $date))
        ->when($nurseId, fn($q) => $q->where('nurse_id', $nurseId))
        ->with('nurse')
        ->get();

    // Already taken slots
    $taken = Appointment::whereDate('scheduled_at', '>=', now()->toDateString())
        ->pluck('scheduled_at')
        ->map(fn($dt) => Carbon::parse($dt)->format('Y-m-d H:i'))
        ->toArray();

    // Compute free slots
    $slots = [];
    foreach ($availabilities as $av) {
        foreach ($av->slots() as $slot) {
            $key = $slot->format('Y-m-d H:i');
            if (!in_array($key, $taken)) {
                $slots[] = [
                    'nurse' => $av->nurse,
                    'datetime' => $slot->copy(),
                ];
            }
        }
    }

    // Sort slots chronologically
    usort($slots, fn($a,$b) => $a['datetime']->lt($b['datetime']) ? -1 : 1);

    return view('student.appointments.create', compact('nurses','date','nurseId','slots'));
}


 /**
     * Return availability slots for a given nurse + date.
     */
    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'nurse_id' => 'required|exists:nurses,id',
            'date'     => 'required|date|after_or_equal:today',
        ]);

        $slots = NurseAvailability::where('nurse_id', $request->nurse_id)
            ->whereDate('date', $request->date)
            ->get(['id', 'start_time', 'end_time']);

        return response()->json($slots);
    }


public function store(Request $request)
{
    $request->validate([
        'appointment_date' => ['required', 'date', 'after_or_equal:today'],
        'appointment_time' => ['required', 'date_format:H:i'],
        'nurse_id'        => ['required', Rule::exists('users', 'id')],
        'reason'          => ['required', 'string', 'max:255'],
        'notes'           => ['nullable', 'string', 'max:1000'],
    ]);

    // Combine date + time
    $scheduledAt = Carbon::parse($request->appointment_date . ' ' . $request->appointment_time);

    // Prevent double booking
    $exists = Appointment::where('nurse_id', $request->nurse_id)
        ->where('scheduled_at', $scheduledAt)
        ->exists();

    if ($exists) {
        return back()
            ->withErrors(['appointment_time' => 'That slot has already been booked. Please choose another.'])
            ->withInput();
    }

    $appt = Appointment::create([
        'student_id'   => auth()->id(),
        'nurse_id'     => $request->nurse_id,
        'scheduled_at' => $scheduledAt,
        'status'       => 'pending',
        'reason'       => $request->reason,
        'notes'        => $request->notes,
         'emergency'    => $request->has('emergency'), // ✅ store true/false
    ]);

    // Notify student
    auth()->user()->notify(new AppointmentBooked($appt));

    return redirect()->route('student.appointments.index')
        ->with('success', '✅ Appointment successfully booked. You will be notified once confirmed.');
}

    

    public function cancel(Appointment $appointment)
    {
        abort_unless($appointment->student_id === auth()->id(), 403);
        if (in_array($appointment->status, ['completed','missed'])) {
            return back()->withErrors('Cannot cancel a completed/missed appointment.');
        }
        $appointment->update(['status'=>'cancelled']);
        return back()->with('success','Appointment cancelled.');
    }
}
