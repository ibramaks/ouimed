<?php
namespace App\Exports;

use App\Models\Appointment;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

class AppointmentsExport implements FromView
{
    protected $from;
    protected $to;

    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function view(): View
    {
        $appointments = Appointment::with(['student','nurse'])
            ->whereBetween('scheduled_at', [$this->from, $this->to])
            ->orderBy('scheduled_at')
            ->get();

        return view('hod.reports_excel', compact('appointments'));
    }
}
