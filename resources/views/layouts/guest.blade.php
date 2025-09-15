<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Hospital Management System') }}</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Dark mode toggle (optional) -->
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">

    <div class="min-h-screen flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8">
        
        <!-- Logo -->
        @if (!empty(trim($logo)))
            <div class="flex justify-center mb-6">
                {{ $logo }}
            </div>
        @endif

        <!-- Card -->
        <div class="w-full max-w-md bg-white dark:bg-gray-800 shadow-lg rounded-2xl p-6 sm:p-8">
            {{ $slot }}
        </div>
    </div>

</body>
</html>
