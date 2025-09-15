@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-6 px-4">

    <h2 class="text-2xl font-bold text-center mb-6 flex items-center justify-center gap-2 text-blue-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 
                     00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Today's Appointments
    </h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-md">
            <span class="font-medium">✔</span> {{ session('success') }}
        </div>
    @endif

    {{-- Empty State --}}
    @if($appointments->isEmpty())
        <div class="p-4 text-center bg-blue-50 text-blue-600 rounded-md shadow">
            ℹ No appointments today.
        </div>
    @else
        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto rounded-lg shadow">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">Student</th>
                        <th class="px-4 py-3 text-left">Time</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Update</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($appointments as $appointment)
                        <tr class="hover:bg-gray-50 {{ $appointment->emergency ? 'bg-red-100 text-red-700 font-semibold' : '' }}">
                            <td class="px-4 py-3">
                                {{ $appointment->student->name }}
                                @if($appointment->emergency)
                                    <span class="ml-2 px-2 py-1 bg-red-600 text-white rounded text-xs">Emergency</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                {{ optional($appointment->scheduled_at)->format('H:i') ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($appointment->status=='confirmed') bg-green-100 text-green-700
                                    @elseif($appointment->status=='rejected') bg-red-100 text-red-700
                                    @elseif($appointment->status=='completed') bg-blue-100 text-blue-700
                                    @elseif($appointment->status=='missed') bg-yellow-100 text-yellow-700
                                    @else bg-gray-100 text-gray-700 @endif">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                                @if($appointment->status=='missed' && $appointment->missed_reason)
                                    <p class="text-xs text-gray-600 mt-1"><strong>Reason:</strong> {{ $appointment->missed_reason }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('nurse.appointments.updateStatus', $appointment) }}" class="flex flex-col gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500">
                                        <option value="confirmed" @selected($appointment->status=='confirmed')>Confirm</option>
                                        <option value="rejected" @selected($appointment->status=='rejected')>Reject</option>
                                        <option value="completed" @selected($appointment->status=='completed')>Completed</option>
                                        <option value="missed" @selected($appointment->status=='missed')>Missed</option>
                                    </select>

                                    {{-- Show reason box only when marking missed --}}
                                    <textarea name="missed_reason" rows="2" placeholder="Reason for missed appointment (if applicable)"
                                        class="border-gray-300 rounded-md text-sm focus:ring-red-500 focus:border-red-500"
                                        @if($appointment->status!=='missed') style="display:none;" @endif>{{ $appointment->missed_reason }}</textarea>

                                    <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
                                        Save
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden space-y-4">
            @foreach($appointments as $appointment)
                <div class="bg-white shadow rounded-lg p-4 {{ $appointment->emergency ? 'border border-red-500 bg-red-50 text-red-700' : '' }}">
                    <h5 class="font-semibold">{{ $appointment->student->name }}</h5>
                    <p class="text-sm"><strong>Time:</strong> {{ optional($appointment->scheduled_at)->format('H:i') ?? 'N/A' }}</p>
                    <p class="text-sm mt-1">
                        <strong>Status:</strong> 
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            @if($appointment->status=='confirmed') bg-green-100 text-green-700
                            @elseif($appointment->status=='rejected') bg-red-100 text-red-700
                            @elseif($appointment->status=='completed') bg-blue-100 text-blue-700
                            @elseif($appointment->status=='missed') bg-yellow-100 text-yellow-700
                            @else bg-gray-100 text-gray-700 @endif">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </p>
                    @if($appointment->status=='missed' && $appointment->missed_reason)
                        <p class="text-xs mt-1"><strong>Reason:</strong> {{ $appointment->missed_reason }}</p>
                    @endif

                    <form method="POST" action="{{ route('nurse.appointments.updateStatus', $appointment) }}" class="flex flex-col gap-2 mt-3">
                        @csrf
                        @method('PUT')
                        <select name="status" class="border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="confirmed" @selected($appointment->status=='confirmed')>Confirm</option>
                            <option value="rejected" @selected($appointment->status=='rejected')>Reject</option>
                            <option value="completed" @selected($appointment->status=='completed')>Completed</option>
                            <option value="missed" @selected($appointment->status=='missed')>Missed</option>
                        </select>
                        <textarea name="missed_reason" rows="2" placeholder="Reason for missed appointment (if applicable)"
                            class="border-gray-300 rounded-md text-sm focus:ring-red-500 focus:border-red-500"
                            @if($appointment->status!=='missed') style="display:none;" @endif>{{ $appointment->missed_reason }}</textarea>

                        <button type="submit" class="w-full px-3 py-1 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
                            Save
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
