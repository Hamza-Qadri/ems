<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen auth-bg animate-gradient flex flex-col sm:justify-center items-center py-10 px-4">
            <div class="flex flex-col items-center gap-4 mb-8">
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 via-sky-500 to-emerald-500 rounded-3xl blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative w-20 h-20 rounded-3xl bg-slate-900/50 backdrop-blur-xl border border-white/10 flex items-center justify-center shadow-2xl">
                        <x-lucide-graduation-cap class="w-10 h-10 text-indigo-400" />
                    </div>
                    <div class="absolute -bottom-1 -right-1 px-2 py-0.5 rounded-full bg-emerald-500 text-[10px] font-bold text-white shadow-lg border border-slate-900">
                        EMS
                    </div>
                </div>
                <div class="text-center space-y-1">
                    <p class="text-sm font-bold tracking-[0.3em] text-slate-400 uppercase">EMS Portal</p>
                </div>
            </div>

            <div class="w-full sm:max-w-md">
                <div class="auth-card rounded-3xl px-8 py-10">
                    {{ $slot }}
                </div>
            </div>

            <div class="mt-8 text-slate-500 text-xs">
                &copy; {{ date('Y') }} Education Management System. All rights reserved.
            </div>
        </div>
    </body>
</html>
