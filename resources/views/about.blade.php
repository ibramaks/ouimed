<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Hospital Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <!-- Navigation -->
    <nav class="bg-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <img src="{{ asset('images/university_logo.png') }}" alt="Logo" class="h-10 w-auto mr-2">
                    <span class="font-bold text-lg">Hospital Management</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-6">
                    <a href="{{ url('/') }}" class="hover:text-gray-200">Home</a>
                    <a href="{{ route('about') }}" class="hover:text-gray-200">About</a>
                    <a href="{{ route('login') }}" class="hover:text-gray-200">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-gray-200">Register</a>
                </div>

                <!-- Mobile Hamburger -->
                <div class="md:hidden">
                    <button id="menu-btn" class="focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Links -->
        <div id="mobile-menu" class="hidden md:hidden px-4 pb-4 space-y-2 bg-blue-700">
            <a href="{{ url('/') }}" class="block hover:text-gray-200">Home</a>
            <a href="{{ route('about') }}" class="block hover:text-gray-200">About</a>
            <a href="{{ route('login') }}" class="block hover:text-gray-200">Login</a>
            <a href="{{ route('register') }}" class="block hover:text-gray-200">Register</a>
        </div>
    </nav>

    <!-- About Content -->
    <main class="flex-grow container mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold text-blue-700 mb-6">About Us</h1>
        <p class="text-gray-700 leading-relaxed mb-4">
            The Oduduwa University Health Center is dedicated to providing quality healthcare services
            to students, staff, and the university community. We prioritize compassionate care,
            professional excellence, and modern medical practices.
        </p>
        <p class="text-gray-700 leading-relaxed mb-4">
            Our facility is equipped to handle primary health concerns, preventive care,
            and health education. We strive to promote wellness and ensure the safety and health
            of everyone in the university community.
        </p>
        <p class="text-gray-700 leading-relaxed mb-10">
            Our team includes experienced nurses, doctors, and administrative staff who work together
            to deliver reliable healthcare services.
        </p>

        <!-- How to Login -->
        <div class="mb-10">
            <h2 class="text-2xl font-semibold text-blue-600 mb-3">How to Login</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-2">
                <li>Go to the <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:underline">Login Page</a>.</li>
                <li>Enter your registered <strong>Email</strong> and <strong>Password</strong>.</li>
                <li>If you’re a student, you’ll be redirected to your <strong>Student Dashboard</strong>.</li>
                <li>If you’re staff or admin, you’ll be taken to your respective dashboard.</li>
            </ul>
        </div>

        <!-- How to Register -->
        <div>
            <h2 class="text-2xl font-semibold text-blue-600 mb-3">How to Register</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-2">
                <li>Go to the <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">Registration Page</a>.</li>
                <li>Fill in your <strong>Name</strong>, <strong>Email</strong>, and <strong>Password</strong>.</li>
                <li>Confirm your password to complete registration.</li>
                <li>New users are automatically assigned the <strong>Student Role</strong> after registration.</li>
                <li>Once registered, you will be logged in and redirected to your <strong>Student Dashboard</strong>.</li>
            </ul>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 text-center py-4 mt-auto">
        <p>&copy; {{ date('Y') }} Hospital Management System. All Rights Reserved.</p>
    </footer>

    <script>
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('mobile-menu');
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
