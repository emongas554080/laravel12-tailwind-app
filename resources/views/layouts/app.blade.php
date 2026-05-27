<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laravel 12 - @yield('title', 'Tailwind CSS App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="text-xl font-bold text-gray-800 hover:text-blue-600 transition">
                        Laravel 12 + Tailwind
                    </a>
                </div>
                <div class="hidden md:flex space-x-6">
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600 transition">Home</a>
                    <a href="{{ url('/features') }}" class="text-gray-700 hover:text-blue-600 transition">Features</a>
                    <a href="{{ url('/about') }}" class="text-gray-700 hover:text-blue-600 transition">About</a>
                    <a href="{{ url('/contact') }}" class="text-gray-700 hover:text-blue-600 transition">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-lg mt-12">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <p class="text-center text-gray-600">&copy; {{ date('Y') }} Laravel 12 with Tailwind CSS. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>