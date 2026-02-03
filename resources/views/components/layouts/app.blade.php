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
    <body class="font-sans antialiased bg-slate-50">
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <x-sidebar />

            <!-- Main Content -->
            <div class="main-content flex-1">
                <!-- Top Bar -->
                <header class="glass sticky top-0 z-50 flex items-center justify-between px-8 py-4 mb-8 rounded-2xl shadow-sm border border-white/20">
                    <div class="flex items-center gap-4">
                        <h2 class="text-xl font-semibold text-slate-800">
                            {{ $header ?? 'Dashboard' }}
                        </h2>
                    </div>

                    <div class="flex items-center gap-6">
                        <button class="relative text-slate-500 hover:text-indigo-600 transition-colors">
                            <x-lucide-bell class="w-6 h-6" />
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[10px] flex items-center justify-center rounded-full border-2 border-white">3</span>
                        </button>

                        <div class="flex items-center gap-3 pl-6 border-l border-slate-200">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500 capitalize">{{ auth()->user()->roles->first()->name ?? 'User' }}</p>
                            </div>
                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold border-2 border-white shadow-sm">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="pl-4">
                            @csrf
                            <button type="submit" class="text-slate-500 hover:text-red-600 transition-colors" title="Logout">
                                <x-lucide-log-out class="w-5 h-5" />
                            </button>
                        </form>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="animate-fade-in">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
