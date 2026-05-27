@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50">
    <div class="max-w-7xl mx-auto px-4 py-16">
        <!-- Hero Section -->
        <div class="text-center">
            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 animate-bounce">
                Laravel 12
            </h1>
            <p class="text-xl md:text-2xl text-gray-600 mb-4">
                with 
                <span class="text-blue-600 font-semibold">Tailwind CSS</span>
            </p>
            <div class="w-24 h-1 bg-blue-600 mx-auto my-6 rounded-full"></div>
            <p class="text-lg text-gray-500 max-w-2xl mx-auto mb-8">
                The perfect combination for modern web development. Build beautiful, responsive applications with ease.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transform hover:scale-105 transition-all duration-200 shadow-lg">
                    Get Started
                </button>
                <button class="bg-gray-200 text-gray-800 px-8 py-3 rounded-lg font-semibold hover:bg-gray-300 transform hover:scale-105 transition-all duration-200">
                    Learn More
                </button>
            </div>
        </div>

        <!-- Features Section -->
        <div class="mt-24">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">
                Why Choose This Stack?
            </h2>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Lightning Fast</h3>
                    <p class="text-gray-600">Laravel 12 with Vite provides blazing fast development experience and build times.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Utility-First CSS</h3>
                    <p class="text-gray-600">Tailwind CSS enables rapid UI development with utility classes and custom designs.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-shadow duration-300">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Modern Ecosystem</h3>
                    <p class="text-gray-600">Latest versions of Laravel, PHP, and modern JavaScript tooling.</p>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="mt-24 bg-white rounded-xl shadow-lg p-8">
            <div class="grid md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-3xl font-bold text-blue-600">Laravel</div>
                    <p class="text-gray-600 mt-2">Version 12</p>
                </div>
                <div>
                    <div class="text-3xl font-bold text-blue-600">Tailwind</div>
                    <p class="text-gray-600 mt-2">Version 4</p>
                </div>
                <div>
                    <div class="text-3xl font-bold text-blue-600">Vite</div>
                    <p class="text-gray-600 mt-2">Latest</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection