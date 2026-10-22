<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Portal Alumni FST') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-[#f0f4f9]">
        <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6 lg:p-8 relative overflow-hidden bg-gradient-to-br from-[#e8eff8] via-[#f3f7fc] to-[#e4edf7]">
            <!-- Subtle Ambient Background Glows -->
            <div class="pointer-events-none absolute -top-40 -left-40 h-[500px] w-[500px] rounded-full bg-blue-300/25 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-40 -right-40 h-[500px] w-[500px] rounded-full bg-sky-300/20 blur-3xl" aria-hidden="true"></div>



            <!-- Main Stage -->
            <div class="w-full max-w-4xl lg:max-w-[960px] z-10 flex justify-center">
                @if (request()->routeIs('login') || request()->routeIs('register'))
                    {{ $slot }}
                @else
                    <div class="w-full max-w-md bg-white rounded-3xl p-8 shadow-2xl shadow-blue-950/10 border border-slate-100">
                        <div class="mb-5 flex justify-center">
                            <a href="/">
                                <img src="{{ asset('assets/logo uinril.png') }}" alt="Logo" class="h-12 w-12 object-contain">
                            </a>
                        </div>
                        {{ $slot }}
                    </div>
                @endif
            </div>
        </div>
    </body>
</html>
