<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Assign Nurse Shift</h2></x-slot>
<div class="py-6 max-w-2xl mx-auto">
    @include('components.flash')
    <form method="POST" action="{{ route('hod.availability.store') }}" class="bg-white p-4 rounded shadow grid gap-4">
        @csrf
        <div>
            <label class="block text-sm mb-1">Nurse</label>
            <select name="nurse_id" class="w-full border rounded p-2" required>
                @foreach($nurses as $n)
                    <option value="{{ $n->id }}">{{ $n->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm mb-1">Date</label>
            <input type="date" name="date" class="w-full border rounded p-2" required>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm mb-1">Start Time</label>
                <input type="time" name="start_time" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block text-sm mb-1">End Time</label>
                <input type="time" name="end_time" class="w-full border rounded p-2" required>
            </div>
        </div>
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="off_duty" value="1" class="rounded">
            <span>Off Duty</span>
        </label>
        <div>
            <button class="px-4 py-2 rounded bg-blue-600 text-white">Save Shift</button>
        </div>
    </form>
</div>
</x-app-layout>
