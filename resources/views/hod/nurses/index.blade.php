@extends('layouts.app')

@section('content')
<div class="container mx-auto py-5 px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-blue-600 flex items-center gap-2">
            <i class="bi bi-person-lines-fill"></i> Nurses
        </h2>
        <a href="{{ route('hod.nurses.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded shadow">
            Add Nurse
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 rounded shadow">
            <thead class="bg-blue-100">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold text-gray-700">Name</th>
                    <th class="py-3 px-4 text-left font-semibold text-gray-700">Email</th>
                    <th class="py-3 px-4 text-center font-semibold text-gray-700">Shifts</th>
                    <th class="py-3 px-4 text-center font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($nurses as $nurse)
                <tr class="border-t hover:bg-gray-50">
                    <td class="py-3 px-4">{{ $nurse->name }}</td>
                    <td class="py-3 px-4">{{ $nurse->email }}</td>
                    <td class="py-3 px-4 text-center">{{ $nurse->nurseAvailabilities->count() }}</td>
                    <td class="py-3 px-4 text-center">
                       
                    
                    <!-- Assign Shift Modal -->
<div x-data="{ open: false }">
    <button @click="open = true" 
        class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
        Assign Shift
    </button>

    <div x-show="open" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div @click.away="open = false" class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h3 class="text-xl font-bold text-blue-600 mb-4 flex items-center gap-2">
                <i class="bi bi-calendar-week"></i> Assign Shift
            </h3>

            <form method="POST" action="{{ route('hod.shifts.assign') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="nurse_id" value="{{ $nurse->id ?? '' }}">

                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Date</label>
                    <input type="date" name="date" 
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="block text-gray-700 font-semibold mb-1">Start Time</label>
                        <input type="time" name="start_time" 
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                    <div class="flex-1">
                        <label class="block text-gray-700 font-semibold mb-1">End Time</label>
                        <input type="time" name="end_time" 
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" @click="open = false" 
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">Cancel</button>
                    <button type="submit" 
                        class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add AlpineJS for modal -->
<script src="//unpkg.com/alpinejs" defer></script>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    
    <div class="mt-4">
        {{ $nurses->links() }}
    </div>
</div>
@endsection
