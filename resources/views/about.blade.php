@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-6">About This Project</h1>
        
        <div class="prose max-w-none">
            <p class="text-gray-700 mb-4">
                This is a demonstration of Laravel 12 integrated with Tailwind CSS using Vite as the build tool.
            </p>
            
            <h2 class="text-2xl font-semibold mt-6 mb-3">Technologies Used</h2>
            <ul class="list-disc list-inside text-gray-700 mb-4">
                <li>Laravel 12 - PHP Framework</li>
                <li>Tailwind CSS 4 - Utility CSS Framework</li>
                <li>Vite - Modern Build Tool</li>
                <li>PHP 8.2+</li>
            </ul>
            
            <h2 class="text-2xl font-semibold mt-6 mb-3">Setup Instructions</h2>
            <div class="bg-gray-100 rounded-lg p-4">
                <code class="text-sm">
                    composer create-project laravel/laravel my-app<br>
                    cd my-app<br>
                    npm install<br>
                    npm install tailwindcss @tailwindcss/vite<br>
                    npm run dev<br>
                    php artisan serve
                </code>
            </div>
        </div>
    </div>
</div>
@endsection