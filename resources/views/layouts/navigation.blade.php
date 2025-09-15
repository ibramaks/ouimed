<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Hospital MS</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        
        @role('student')
          <li class="nav-item">
            <a class="nav-link" href="{{ route('student.dashboard') }}">
              <i class="bi bi-calendar-plus"></i> Book Appointment
            </a>
          </li>
        @endrole

        @role('nurse')
          <li class="nav-item">
            <a class="nav-link" href="{{ route('nurse.dashboard') }}">
              <i class="bi bi-list-check"></i> My Appointments
            </a>
          </li>
        @endrole

        @role('hod')
          <li class="nav-item">
            <a class="nav-link" href="{{ route('hod.dashboard') }}">
              <i class="bi bi-speedometer2"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('hod.dashboard') }}">
              <i class="bi bi-calendar3"></i> Schedule
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('hod.reports') }}">
              <i class="bi bi-bar-chart"></i> Reports
            </a>
          </li>
        @endrole

        <li class="nav-item">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light ms-3" type="submit">
              <i class="bi bi-box-arrow-right"></i> Logout
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>
<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">HOD Dashboard</h2></x-slot>
    <div class="py-6 max-w