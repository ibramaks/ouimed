<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oduduwa University Health Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js for mobile menu toggle -->
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-50 font-sans flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed w-full z-50" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/university_logo.png') }}" alt="University Logo" class="h-10 w-auto">
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600 font-medium">Home</a>
                   <a href="{{ route('about') }}" class="block text-gray-700 hover:text-blue-600 font-medium">About</a>
                 <!--   <a href="#contact" class="text-gray-700 hover:text-blue-600 font-medium">Contact</a> -->
                    <a href="{{ route('register') }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                        Register
                    </a>
                </div>

                <!-- Mobile Hamburger -->
                <div class="md:hidden">
                    <button @click="open = !open" class="text-gray-700 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" class="md:hidden bg-white shadow-md">
            <div class="space-y-2 px-4 pt-2 pb-4">
                <a href="{{ url('/') }}" class="block text-gray-700 hover:text-blue-600 font-medium">Home</a>
                <a href="{{ route('about') }}" class="block text-gray-700 hover:text-blue-600 font-medium">About</a>
              <!--  <a href="#contact" class="block text-gray-700 hover:text-blue-600 font-medium">Contact</a>-->
                <a href="{{ route('register') }}" 
                   class="block text-center px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                    Register
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero flex flex-col items-center justify-center text-center text-white h-screen pt-16"
         style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('images/healthcenter.png') }}') no-repeat center center; background-size: cover;">
        
        <!-- Logo -->
        <img src="{{ asset('images/university_logo.png') }}" alt="University Logo" class="w-28 mb-6">

        <!-- Title & Subtitle -->
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Oduduwa University Health Center</h1>
        <p class="text-lg md:text-xl max-w-2xl">Providing trusted healthcare services to students and staff with compassion and professionalism.</p>
        
        <!-- Buttons -->
        <div class="mt-8 flex flex-col md:flex-row gap-4">
            <a href="{{ route('login') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg text-lg shadow hover:bg-blue-700 transition">Student Login</a>
            <a href="{{ route('login') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg text-lg shadow hover:bg-green-700 transition">Staff Login</a>
            <a href="{{ route('login') }}" class="px-6 py-3 bg-red-600 text-white rounded-lg text-lg shadow hover:bg-red-700 transition">Admin Login</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 text-center py-4 mt-auto">
        <p>&copy; {{ date('Y') }} Oduduwa University Health Center. All Rights Reserved.</p>
    </footer>

</body>
</html>
