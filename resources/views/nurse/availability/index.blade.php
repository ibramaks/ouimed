@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">My Availability</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Button to add availability --}}
    <div class="mb-6">
        <a href="{{ route('nurse.availability.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
            + Add Availability
        </a>
    </div>

    {{-- Availability List --}}
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full text-sm text-gray-700">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Start</th>
                    <th class="px-4 py-3">End</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($availabilities as $availability)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($availability->date)->format('M d, Y') }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($availability->start_time)->format('H:i') }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($availability->end_time)->format('H:i') }}</td>
                        <td class="px-4 py-3">
                            @if($availability->off_duty)
                                <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-600">Off Duty</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-600">Available</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 space-x-2">
                            <form action="{{ route('nurse.availability.destroy', $availability->id) }}" method="POST" onsubmit="return confirm('Remove this availability?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No availability records yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
