<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">All Nurse Shifts</h2></x-slot>
<div class="py-6 max-w-6xl mx-auto">
    <a href="{{ route('hod.availability.create') }}" class="px-4 py-2 rounded bg-blue-600 text-white">Assign Shift</a>
    <div class="mt-4 bg-white rounded shadow">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-left">Nurse</th>
                    <th class="p-3">Date</th>
                    <th class="p-3">Start</th>
                    <th class="p-3">End</th>
                    <th class="p-3">Off Duty</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $it)
                <tr class="border-t">
                    <td class="p-3">{{ $it->nurse->name }}</td>
                    <td class="p-3">{{ $it->date->format('Y-m-d') }}</td>
                    <td class="p-3">{{ $it->start_time }}</td>
                    <td class="p-3">{{ $it->end_time }}</td>
                    <td class="p-3">{{ $it->off_duty ? 'Yes' : 'No' }}</td>
                </tr>
                @empty
                <tr><td class="p-3" colspan="5">No shifts assigned.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
</x-app-layout>
