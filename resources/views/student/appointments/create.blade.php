@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow-lg rounded-lg">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
        <i class="bi bi-calendar2-plus mr-2 text-primary"></i>
        Create Appointment
    </h2>

    <form action="{{ route('student.appointments.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Date -->
        <div>
            <label for="appointment_date" class="block text-sm font-medium text-gray-700">Appointment Date</label>
            <input type="date" id="appointment_date" name="appointment_date"
                class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                required>
        </div>

        <!-- Time -->
        <div>
            <label for="appointment_time" class="block text-sm font-medium text-gray-700">Appointment Time</label>
            <input type="time" id="appointment_time" name="appointment_time"
                class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                required>
        </div>

        <!-- Reason -->
        <div>
            <label for="reason" class="block text-sm font-medium text-gray-700">Reason for Appointment</label>
            <select id="reason" name="reason"
                class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                required>
                <option value="">-- Select Reason --</option>
                <option value="Medical Checkup">Medical Checkup</option>
                <option value="Receipt">Receipt</option>
                <option value="Lab Test">Lab Test</option>
                <option value="Consulting">Consulting</option>
                <!--<option value="To See Doctor">To See Doctor</option> -->
            </select>
        </div>

        <!-- Emergency Case -->
        <div class="flex items-center">
            <input id="emergency" name="emergency" type="checkbox" value="1"
                class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
            <label for="emergency" class="ml-2 block text-sm text-red-700 font-semibold">
                Emergency Case (Immediate Walk-in)
            </label>
        </div>

        <!-- Nurse -->
<div>
    <label for="nurse_id" class="block text-sm font-medium text-gray-700">Select Nurse</label>
    <select id="nurse_id" name="nurse_id"
        class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
        required>
        <option value="">-- Choose Nurse --</option>
        @foreach($nurses as $nurse)
            <option value="{{ $nurse->id }}">{{ $nurse->name }}</option>
        @endforeach
    </select>
</div>

        <!-- Notes -->
        <div>
            <label for="notes" class="block text-sm font-medium text-gray-700">Additional Notes (Optional)</label>
            <textarea id="notes" name="notes" rows="3"
                class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
        </div>

        <!-- Submit -->
        <div class="flex justify-end">
            <button type="submit"
                class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700 focus:outline-none">
                Book Appointment
            </button>
        </div>
    </form>
</div>
@endsection
