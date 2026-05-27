@extends('layouts.app')

@section('title', 'Features')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-center text-gray-900 mb-12">Features</h1>
    
    <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-semibold mb-4 text-blue-600">Laravel Features</h2>
            <ul class="space-y-3 text-gray-700">
                <li class="flex items-center">✓ Eloquent ORM</li>
                <li class="flex items-center">✓ Blade Templating</li>
                <li class="flex items-center">✓ Routing System</li>
                <li class="flex items-center">✓ Middleware Support</li>
                <li class="flex items-center">✓ Authentication Ready</li>
            </ul>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-semibold mb-4 text-purple-600">Tailwind Features</h2>
            <ul class="space-y-3 text-gray-700">
                <li class="flex items-center">✓ Utility-First CSS</li>
                <li class="flex items-center">✓ Responsive Design</li>
                <li class="flex items-center">✓ Dark Mode Ready</li>
                <li class="flex items-center">✓ Customizable Themes</li>
                <li class="flex items-center">✓ Zero Runtime CSS</li>
            </ul>
        </div>
    </div>
</div>
@endsection