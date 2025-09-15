@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">All Student Appointments</h1>
    <table class="table-auto w-full border-collapse border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">Student</th>
                <th class="border px-4 py-2">Reason</th>
                <th class="border px-4 py-2">Date</th>
                <th class="border px-4 py-2">Time</th>
                <th class="border px-4 py-2">Nurse</th>
                <th class="border px-4 py-2">Emergency</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($appointments as $appointment)
                <tr>
                    <td class="border px-4 py-2">{{ $appointment->student->name }}</td>
                    <td class="border px-4 py-2">{{ $appointment->reason }}</td>
                    <td class="border px-4 py-2">{{ $appointment->date }}</td>
                    <td class="border px-4 py-2">{{ $appointment->start_time }} - {{ $appointment->end_time }}</td>
                    <td class="border px-4 py-2">{{ $appointment->nurse->name ?? 'N/A' }}</td>
                    <td class="border px-4 py-2">
                        @if($appointment->is_emergency)
                            <span class="text-red-500 font-bold">Yes</span>
                        @else
                            No
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
