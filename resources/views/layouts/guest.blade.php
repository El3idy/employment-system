<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Employment System') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .font-display { font-family: 'Fraunces', serif; }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-white flex h-screen overflow-hidden">
        <div class="hidden lg:flex lg:w-1/2 bg-gray-900 text-white p-12 flex-col justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <svg class="w-8 h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <span class="font-semibold text-xl tracking-wider">{{ config('app.name') }}</span>
                </div>
            </div>
            <div class="max-w-md mt-16">
                <h1 class="text-5xl font-serif font-bold leading-tight mb-6">
                    Where careers<br>begin.
                </h1>
                <p class="text-gray-400 text-lg mb-10 leading-relaxed">
                    One platform where employers post real roles, candidates apply with one click, and every application gets tracked from first look to final offer.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 text-gray-300">
                        <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                        Employers manage job posts end-to-end
                    </li>
                    <li class="flex items-center gap-3 text-gray-300">
                        <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                        Candidates apply and track status live
                    </li>
                    <li class="flex items-center gap-3 text-gray-300">
                        <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                        Admins oversee the whole pipeline
                    </li>
                </ul>
            </div>
            <div class="text-sm text-gray-500">
                &copy; {{ date('Y') }} {{ config('app.name') }}
            </div>
        </div>
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-24 overflow-y-auto">
            <div class="w-full max-w-md">
                <div class="lg:hidden flex items-center gap-3 mb-8 text-gray-900">
                    <svg class="w-8 h-8 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <span class="font-bold text-xl">{{ config('app.name') }}</span>
                </div>
                {{ $slot }}
            </div>

        </div>
    </body>
</html>