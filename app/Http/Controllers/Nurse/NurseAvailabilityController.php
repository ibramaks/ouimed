<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\NurseAvailability;
use Illuminate\Http\Request;

class NurseAvailabilityController extends Controller
{
    public function index()
    {
        $availabilities = NurseAvailability::where('nurse_id', auth()->user()->id)
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        return view('nurse.availability.index', compact('availabilities'));
    }

    public function create()
    {
        return view('nurse.availability.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date'       => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i', 'after:start_time'],
            'off_duty'   => ['nullable', 'boolean'],
        ]);

        NurseAvailability::create([
            'nurse_id'   => auth()->user()->id,
            'date'       => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time'   => $validated['end_time'],
            'off_duty'   => $validated['off_duty'] ?? false,
        ]);

        return redirect()->route('nurse.availability.index')
            ->with('success', 'Availability added successfully.');
    }

    public function destroy($id)
    {
        try {
            $availability = NurseAvailability::where('nurse_id', auth()->user()->id)
                ->findOrFail($id);

            $availability->delete();

            return redirect()->back()->with('success', 'Availability removed.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Unable to delete availability.');
        }
    }
}
