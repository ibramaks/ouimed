@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2 class="mb-4 text-center">
        <i class="bi bi-journal-check text-primary"></i> My Appointments
    </h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($appointments->isEmpty())
        <div class="alert alert-info text-center shadow-sm">
            <i class="bi bi-info-circle"></i> You don’t have any appointments yet.
            <br>
            <a href="{{ route('student.appointments.create') }}" class="btn btn-sm btn-primary mt-2">
                <i class="bi bi-plus-circle"></i> Book Appointment
            </a>
        </div>
    @else
        <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full text-sm text-gray-700">
            <thead>
                <tr class="bg-gray-100 text-left">
                        <th class="px-4 py-3">Nurse</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Time</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appt)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $appt->nurse->name }}</td>
                            <td class="px-4 py-3">{{ $appt->scheduled_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">{{ $appt->scheduled_at->format('H:i') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-600 
                                    @if($appt->status=='confirmed') bg-success 
                                    @elseif($appt->status=='pending') bg-warning text-dark 
                                    @elseif($appt->status=='rejected') bg-danger 
                                    @elseif($appt->status=='cancelled') bg-secondary 
                                    @else bg-info @endif">
                                    {{ ucfirst($appt->status) }}
                                </span>
                            </td>
                            <td>
                                @if(!in_array($appt->status,['completed','missed','cancelled']))
                                    <form method="POST" action="{{ route('student.appointments.cancel', $appt) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </button>
                                    </form>
                                @else
                                    <em>N/A</em>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $appointments->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
