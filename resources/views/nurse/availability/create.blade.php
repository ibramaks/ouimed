@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 p-4 rounded bg-green-100 text-green-700 border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    <h1 class="text-2xl font-bold mb-6">Add Availability</h1>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg">
            <ul class="list-disc ml-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="{{ route('nurse.availability.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Date --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Date</label>
                <input type="date" name="date" 
                       value="{{ old('date') }}"
                       class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500 @error('date') border-red-500 @enderror" 
                       required>
                @error('date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Start & End Time --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Start Time</label>
                    <input type="time" name="start_time" 
                           value="{{ old('start_time') }}"
                           class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500 @error('start_time') border-red-500 @enderror" 
                           required>
                    @error('start_time')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">End Time</label>
                    <input type="time" name="end_time" 
                           value="{{ old('end_time') }}"
                           class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500 @error('end_time') border-red-500 @enderror" 
                           required>
                    @error('end_time')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Off Duty Checkbox --}}
            <div class="flex items-center">
                <input type="hidden" name="off_duty" value="0"> {{-- Ensures it submits even if unchecked --}}
                <input type="checkbox" name="off_duty" value="1" 
                       {{ old('off_duty') ? 'checked' : '' }}
                       class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                <label class="ml-2 block text-sm text-gray-700">Mark as Off Duty</label>
            </div>

            {{-- Actions --}}
            <div class="flex space-x-3">
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">Save</button>
                <a href="{{ route('nurse.availability.index') }}" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
