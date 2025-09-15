<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OUHCASS Health Center Appointment Scheduling System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 p-4 text-white shadow-md">
        <div class="container mx-auto flex justify-between">
            <a href="{{ url('/') }}" class="font-bold text-xl flex items-center">
                🏥 OUHCASS Health Center
            </a>
            <ul class="flex space-x-6">

                @role('student')
                    <li><a href="{{ route('student.appointments.create') }}" class="hover:underline">📅 Book</a></li>
                    <li><a href="{{ route('student.appointments.index') }}" class="hover:underline">📖 History</a></li>
                @endrole

                @role('nurse')
                    <li><a href="{{ route('nurse.appointments.index') }}" class="hover:underline">📝 Appointments</a></li>
                    <li><a href="{{ route('nurse.availability.index') }}" class="hover:underline">⏰ Availability</a></li>
                @endrole

                @role('hod')
                    <li><a href="{{ route('hod.dashboard') }}" class="hover:underline">📆 Schedule</a></li>
                    <li><a href="{{ route('hod.reports') }}" class="hover:underline">📊 Reports</a></li>
                    <li><a href="{{ route('hod.nurses.index') }}" class="hover:underline">📊 Nurses</a></li>
                    <li><a href="{{ route('hod.students') }}" class="hover:underline">📊 Student</a></li>
                @endrole

                <li>
                    <a href="{{ route('logout') }}" class="hover:underline text-red-300"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        🚪 Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                </li>
            </ul>
        </div>
    </nav>

    <main class="container mx-auto mt-6 bg-white shadow-md p-6 rounded-lg">
        @yield('content')
    </main>
</body>
</html>
