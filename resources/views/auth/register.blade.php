<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Hospital Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">

    <!-- Navigation -->
    <nav class="bg-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <img src="{{ asset('images/university_logo.png') }}" alt="Logo" class="h-10 w-auto mr-2">
                   <!-- <span class="font-bold text-lg">Hospital Management</span> -->
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-6">
                    <a href="{{ url('/') }}" class="hover:text-gray-200">Home</a>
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
            <a href="{{ route('register') }}" class="block hover:text-gray-200">Register</a>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="flex-grow flex items-center justify-center">
        <div class="w-full max-w-md bg-white shadow-lg rounded-2xl overflow-hidden">

            <!-- Header -->
            <div class="bg-blue-600 text-white text-center py-6">
                <img src="{{ asset('images/university_logo.png') }}" alt="Logo" class="mx-auto w-20 mb-3">
                <h1 class="text-xl font-semibold flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 01-8 0m8 0a4 4 0 01-8 0m8 0v6a4 4 0 01-8 0V7m8 0H8"/>
                    </svg>
                    Create Account
                </h1>
            </div>

            <!-- Body -->
            <div class="p-6">
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 px-4 py-2 rounded-lg mb-4 text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-gray-700 font-medium mb-1">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none @error('name') border-red-500 @enderror"
                               required autofocus>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none @error('email') border-red-500 @enderror"
                               required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
                        <input type="password" id="password" name="password"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none @error('password') border-red-500 @enderror"
                               required>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-gray-700 font-medium mb-1">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                               required>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                        Register
                    </button>
                </form>
            </div>

            
        </div>
     
    </div>
    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 text-center py-4 mt-auto">
        <p>&copy; {{ date('Y') }} Oduduwa University Health Center. All Rights Reserved.</p>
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
