<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Employment System') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gray-50 font-sans text-gray-900 selection:bg-yellow-500 selection:text-white">
        <nav class="bg-gray-900 text-white px-6 py-4 flex justify-between items-center border-b border-gray-800">
            <div class="flex items-center gap-3">
                <svg class="w-8 h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
                <span class="font-bold text-xl tracking-wider">{{ config('app.name') }}</span>
            </div>
            <div class="flex gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-semibold hover:text-yellow-400 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-yellow-400 transition">Log in</a>
                @endauth
            </div>
        </nav>
        <div class="bg-gray-900 text-white pt-20 pb-32 px-6 text-center">
            <h1 class="text-5xl md:text-6xl font-serif font-bold tracking-tight mb-6">
                Find Your Next Opportunity
            </h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto leading-relaxed">
                Connecting top employers with talented professionals. Post jobs, apply with your CV, and manage your career pipeline directly.
            </p>
        </div>
        <div class="max-w-6xl mx-auto px-6 -mt-16 grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
            <div class="bg-white rounded-2xl shadow-xl p-10 border-t-4 border-yellow-500 hover:shadow-2xl transition duration-300">
                <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center mb-6 text-gray-900">
                    <svg class="w-8 h-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" /></svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-4">I'm an Employer</h2>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Post job listings, review applications, and communicate directly with the best candidates in the industry.
                </p>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('register') }}?role=employer" class="w-full text-center bg-gray-900 text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition">Register as Employer</a>
                    <a href="{{ route('login') }}" class="w-full text-center text-gray-600 py-3 font-medium hover:text-gray-900 transition">Already have an account? Log in</a>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-10 border-t-4 border-gray-900 hover:shadow-2xl transition duration-300">
                <div class="w-14 h-14 bg-yellow-50 rounded-xl flex items-center justify-center mb-6 text-yellow-600">
                    <svg class="w-8 h-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-4">I'm Looking for Work</h2>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Browse active job listings, upload your CV securely, and apply to positions that match your exact skillset.
                </p>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('register') }}?role=employee" class="w-full text-center bg-yellow-500 text-gray-900 py-3 rounded-lg font-semibold hover:bg-yellow-400 transition">Register as Employee</a>
                    <a href="{{ route('login') }}" class="w-full text-center text-gray-600 py-3 font-medium hover:text-gray-900 transition">Already have an account? Log in</a>
                </div>
            </div>
        </div>
        <footer class="mt-20 pb-10 text-center text-gray-500 text-sm">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <div class="mt-4">
                Admin? <a href="{{ url('/admin/login') }}" class="text-gray-900 font-semibold hover:text-yellow-600 transition underline decoration-2 underline-offset-4">Access the admin panel here</a>
            </div>
        </footer>
    </body>
</html>