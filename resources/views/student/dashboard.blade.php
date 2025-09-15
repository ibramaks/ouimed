@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-blue-600 flex items-center justify-center gap-2">
            <i class="bi bi-person-badge"></i>
            Student Dashboard
        </h1>
        <p class="text-gray-500 mt-2">Manage your health appointments with ease.</p>
    </div>

    <!-- Dashboard Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 justify-center">
        <!-- My Appointments -->
        <a href="{{ route('student.appointments.index') }}" 
           class="block bg-white rounded-2xl shadow-md hover:shadow-xl transition transform hover:-translate-y-1 p-6 text-center">
            <i class="bi bi-journal-check text-blue-600 text-4xl"></i>
            <h5 class="mt-4 text-lg font-semibold text-gray-800">My Appointments</h5>
            <p class="text-gray-500 text-sm mt-2">View and manage your scheduled appointments.</p>
        </a>

        <!-- Book Appointment -->
        <a href="{{ route('student.appointments.create') }}" 
           class="block bg-white rounded-2xl shadow-md hover:shadow-xl transition transform hover:-translate-y-1 p-6 text-center">
            <i class="bi bi-calendar-plus text-green-600 text-4xl"></i>
            <h5 class="mt-4 text-lg font-semibold text-gray-800">Book Appointment</h5>
            <p class="text-gray-500 text-sm mt-2">Schedule a new appointment in just a few steps.</p>
        </a>
    </div>
</div>
@endsection
