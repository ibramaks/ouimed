@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">
        <i class="bi bi-speedometer2 text-primary"></i> Admin (HOD) Dashboard
    </h1>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white shadow rounded-lg p-5 border-l-4 border-blue-500">
            <h2 class="text-gray-600">Appointments</h2>
            <p class="text-2xl font-bold">{{ $appointmentsCount }}</p>
        </div>

        <div class="bg-white shadow rounded-lg p-5 border-l-4 border-green-500">
            <h2 class="text-gray-600">Students</h2>
            <p class="text-2xl font-bold">{{ $studentsCount }}</p>
        </div>

        <div class="bg-white shadow rounded-lg p-5 border-l-4 border-purple-500">
            <h2 class="text-gray-600">Nurses</h2>
            <p class="text-2xl font-bold">{{ $nursesCount }}</p>
        </div>

        <div class="bg-white shadow rounded-lg p-5 border-l-4 border-red-600">
            <h2 class="text-gray-600">Emergency</h2>
            <p class="text-2xl font-bold text-red-600">{{ $emergencyCount }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-bold mb-4">Filter Appointments</h2>
        <form method="GET" action="{{ route('hod.dashboard') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <input type="date" name="from" value="{{ request('from') }}" class="border rounded p-2">
            <input type="date" name="to" value="{{ request('to') }}" class="border rounded p-2">

            <select name="status" class="border rounded p-2">
                <option value="">-- Status --</option>
                <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ request('status')=='completed' ? 'selected' : '' }}>Completed</option>
                <option value="missed" {{ request('status')=='missed' ? 'selected' : '' }}>Missed</option>
            </select>

            <select name="nurse_id" class="border rounded p-2">
                <option value="">-- Nurse --</option>
                @foreach($nurses as $nurse)
                    <option value="{{ $nurse->id }}" {{ request('nurse_id')==$nurse->id ? 'selected' : '' }}>
                        {{ $nurse->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Filter</button>
        </form>
    </div>

    {{-- Future Appointments Table --}}
    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Upcoming Appointments</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 border">#</th>
                        <th class="py-2 px-4 border">Student</th>
                        <th class="py-2 px-4 border">Nurse</th>
                        <th class="py-2 px-4 border">Date</th>
                        <th class="py-2 px-4 border">Time</th>
                        <th class="py-2 px-4 border">Status</th>
                        <th class="py-2 px-4 border">Emergency</th>
                        <th class="py-2 px-4 border">Reassign</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $index => $appointment)
                        <tr>
                            <td class="py-2 px-4 border">{{ $appointments->firstItem() + $index }}</td>
                            <td class="py-2 px-4 border">{{ $appointment->student->name ?? 'N/A' }}</td>
                            <td class="py-2 px-4 border">{{ $appointment->nurse->name ?? 'N/A' }}</td>
                            <td class="py-2 px-4 border">
                                {{ \Carbon\Carbon::parse($appointment->date ?? $appointment->scheduled_at)->format('d M Y') }}
                            </td>
                            <td class="py-2 px-4 border">
                                @if($appointment->start_time && $appointment->end_time)
                                    {{ $appointment->start_time }} - {{ $appointment->end_time }}
                                @else
                                    {{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('h:i A') }}
                                @endif
                            </td>
                            <td class="py-2 px-4 border">
                                <span class="px-2 py-1 rounded text-xs 
                                    @if($appointment->status == 'completed') bg-green-200 text-green-700
                                    @elseif($appointment->status == 'missed') bg-red-200 text-red-700
                                    @else bg-yellow-200 text-yellow-700 @endif">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                            <td class="py-2 px-4 border">
                                @if($appointment->emergency)
                                    <span class="bg-red-500 text-white px-2 py-1 rounded text-xs">Yes</span>
                                @else
                                    <span class="bg-gray-300 px-2 py-1 rounded text-xs">No</span>
                                @endif
                            </td>
                            <td class="py-2 px-4 border">
                                <form action="{{ route('hod.appointments.reassign', $appointment->id) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    <select name="nurse_id" class="border rounded p-1 text-sm">
                                        @foreach($nurses as $nurse)
                                            <option value="{{ $nurse->id }}" {{ $appointment->nurse_id == $nurse->id ? 'selected' : '' }}>
                                                {{ $nurse->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded text-xs">Reassign</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-4 text-center text-gray-500">No upcoming appointments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $appointments->withQueryString()->links() }}
        </div>
    </div>

    {{-- Nurses Availability --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-bold mb-4">Nurses Availability</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 border">Nurse</th>
                        <th class="py-2 px-4 border">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nurses as $nurse)
                        <tr>
                            <td class="py-2 px-4 border">{{ $nurse->name }}</td>
                            <td class="py-2 px-4 border">
                                @if($nurse->is_on_duty)
                                    <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">On Duty</span>
                                @else
                                    <span class="bg-gray-500 text-white px-2 py-1 rounded text-xs">Off Duty</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="py-4 text-center text-gray-500">No nurses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
