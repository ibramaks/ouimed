<?php

namespace App\Http\Controllers\Hod;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\NurseAvailability;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AppointmentsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;


class HodController extends Controller
{
   


public function dashboard(Request $request)
{
    $from = Carbon::parse($request->input('from', now()->subWeeks(1)->toDateString()))->startOfDay();
    $to   = Carbon::parse($request->input('to', now()->toDateString()))->endOfDay();

    // Appointments with student & nurse
    $appointments = Appointment::with(['student','nurse'])
        ->between($from,$to)
        ->orderBy('scheduled_at')
        ->paginate(20);

    // Dashboard stats
    $appointmentsCount = Appointment::between($from,$to)->count();
    $studentsCount     = User::role('student')->count();
    $nursesCount       = User::role('nurse')->count();
    $emergencyCount    = Appointment::where('emergency', true)->between($from,$to)->count();

    // Nurses availability (on duty/off duty)
    $today = Carbon::today()->toDateString();
    $now   = Carbon::now()->format('H:i:s');

    $nurses = User::role('nurse')->get();
    foreach ($nurses as $nurse) {
        $slot = NurseAvailability::where('nurse_id', $nurse->id)
            ->where('date', $today)
            ->first();

        $nurse->is_on_duty = $slot && $slot->start_time <= $now && $slot->end_time >= $now;
    }

    return view('hod.dashboard', compact(
        'appointments','appointmentsCount','studentsCount','nursesCount','emergencyCount','nurses','from','to'
    ));
}


    public function reassign(Request $request, Appointment $appointment)
    {
        $request->validate([
            'nurse_id' => ['required','exists:users,id']
        ]);

        $appointment->update(['nurse_id'=>$request->nurse_id]);
        return back()->with('success','Appointment reassigned.');
    }

    public function availabilityIndex()
    {
        $items = NurseAvailability::with('nurse')->orderByDesc('date')->paginate(20);
        return view('hod.availability.index', compact('items'));
    }

    public function availabilityCreate()
    {
        $nurses = User::role('nurse')->orderBy('name')->get();
        return view('hod.availability.create', compact('nurses'));
    }

 // List all nurses
    public function nursesIndex()
    {
        $nurses = User::role('nurse')->orderBy('name')->paginate(20);
        return view('hod.nurses.index', compact('nurses'));
    }

    // Show form to create a nurse
    public function nursesCreate()
    {
        return view('hod.nurses.create');
    }

    // Store new nurse
    public function nursesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $nurse = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $nurse->assignRole('nurse');

        return redirect()->route('hod.nurses.index')->with('success', 'Nurse added successfully.');
    }


    public function students()
{
    $students = User::role('student')->get(); 
    return view('hod.students.index', compact('students'));
}

public function createStudent()
{
    return view('hod.students.create');
}

public function storeStudent(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ]);

    $student = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    $student->assignRole('student'); // student role must exist

    return redirect()->route('hod.students')->with('success', 'Student created successfully.');
}

    public function availabilityStore(Request $request)
    {
        $request->validate([
            'nurse_id' => ['required','exists:users,id'],
            'date' => ['required','date','after_or_equal:today'],
            'start_time' => ['required','date_format:H:i'],
            'end_time' => ['required','date_format:H:i','after:start_time'],
            'off_duty' => ['nullable','boolean']
        ]);

        NurseAvailability::create($request->only('nurse_id','date','start_time','end_time') + [
            'off_duty' => (bool) $request->off_duty,
        ]);

        return redirect()->route('hod.availability.index')->with('success','Shift saved.');
    }

// View all student appointments
    public function appointments()
{
    $appointments = Appointment::with(['student', 'nurse'])
        ->orderBy('scheduled_at', 'desc')
        ->paginate(20);

    return view('hod.appointments.index', compact('appointments'));
}

    // View nurse availability (on-duty/off-duty)
    public function nurseAvailability()
    {
        $today = Carbon::today()->toDateString();
        $now = Carbon::now()->format('H:i:s');

        $nurses = Nurse::with(['availabilities' => function ($q) use ($today) {
            $q->where('date', $today);
        }])->get();

        // Tag on-duty vs off-duty
        foreach ($nurses as $nurse) {
            $slot = $nurse->availabilities->first();
            if ($slot && $slot->start_time <= $now && $slot->end_time >= $now) {
                $nurse->status = 'On Duty';
            } else {
                $nurse->status = 'Off Duty';
            }
        }

        return view('hod.nurses.index', compact('nurses'));
    }



    public function reports(Request $request)
{
    $from = Carbon::parse($request->input('from', now()->subWeeks(1)->toDateString()))->startOfDay();
    $to   = Carbon::parse($request->input('to', now()->toDateString()))->endOfDay();

    // Stats for the selected period
    $counts = [
        'total'     => Appointment::between($from, $to)->count(),
        'pending'   => Appointment::where('status','pending')->between($from, $to)->count(),
        'confirmed' => Appointment::where('status','confirmed')->between($from, $to)->count(),
        'completed' => Appointment::where('status','completed')->between($from, $to)->count(),
        'missed'    => Appointment::where('status','missed')->between($from, $to)->count(),
        'cancelled' => Appointment::where('status','cancelled')->between($from, $to)->count(),
    ];

    // Peak hours
    $peak = Appointment::between($from, $to)
        ->selectRaw('HOUR(scheduled_at) as hour, COUNT(*) as total')
        ->groupBy('hour')
        ->orderByDesc('total')
        ->get();

    return view('hod.reports', compact('counts','peak','from','to'));
}

// Export PDF
public function exportPdf(Request $request)
{
    $from = Carbon::parse($request->input('from', now()->subWeeks(1)->toDateString()))->startOfDay();
    $to = Carbon::parse($request->input('to', now()->toDateString()))->endOfDay();

    $appointments = Appointment::with(['student','nurse'])->between($from,$to)->orderBy('scheduled_at')->get();

    $pdf = Pdf::loadView('hod.reports_pdf', compact('appointments','from','to'));
    return $pdf->download('appointments_report_'.$from->toDateString().'_to_'.$to->toDateString().'.pdf');
}

// Export Excel
public function exportExcel(Request $request)
{
    $from = Carbon::parse($request->input('from', now()->subWeeks(1)->toDateString()))->startOfDay();
    $to = Carbon::parse($request->input('to', now()->toDateString()))->endOfDay();

    return Excel::download(new AppointmentsExport($from, $to), 'appointments_report_'.$from->toDateString().'_to_'.$to->toDateString().'.xlsx');
}


public function assignShift(Request $request)
{
    $request->validate([
        'nurse_id' => 'required|exists:users,id',
        'date' => 'required|date|after_or_equal:today',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time',
    ]);

    \App\Models\NurseAvailability::create([
        'nurse_id' => $request->nurse_id,
        'date' => $request->date,
        'start_time' => $request->start_time,
        'end_time' => $request->end_time,
    ]);

    return back()->with('success', 'Shift assigned successfully.');
}





}
