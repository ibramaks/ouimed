@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
    
    <!-- Page Title -->
    <h2 class="text-2xl font-bold text-gray-800 mb-8 flex items-center gap-2">
        <i class="bi bi-speedometer2 text-indigo-600"></i>
        Nurse Dashboard
    </h2>

    <!-- Dashboard Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Appointments Card -->
        <div class="bg-white shadow-md rounded-2xl p-6 text-center hover:shadow-lg transition">
            <div class="flex justify-center items-center mb-3">
                <i class="bi bi-calendar-check text-4xl text-indigo-600"></i>
            </div>
            <h5 class="text-lg font-semibold text-gray-700 mb-4">Appointments</h5>
            <a href="{{ route('nurse.appointments.index') }}"
               class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                View Appointments
            </a>
        </div>

        <!-- Availability Card -->
        <div class="bg-white shadow-md rounded-2xl p-6 text-center hover:shadow-lg transition">
            <div class="flex justify-center items-center mb-3">
                <i class="bi bi-clock-history text-4xl text-green-600"></i>
            </div>
            <h5 class="text-lg font-semibold text-gray-700 mb-4">Availability</h5>
            <a href="{{ route('nurse.availability.index') }}"
               class="inline-block bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                Manage Availability
            </a>
        </div>

    </div>
</div>
@endsection
