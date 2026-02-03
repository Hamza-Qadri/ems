<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Unified SMS - Professional School Management</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .hero-gradient {
                background: radial-gradient(circle at top right, rgba(79, 70, 229, 0.1), transparent),
                            radial-gradient(circle at bottom left, rgba(212, 175, 55, 0.05), transparent);
            }
            .floating {
                animation: floating 3s ease-in-out infinite;
            }
            @keyframes floating {
                0% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
                100% { transform: translateY(0px); }
            }
        </style>
    </head>
    <body class="antialiased font-sans bg-slate-50 text-slate-900">
        <div class="relative min-h-screen hero-gradient overflow-hidden">
            <!-- Navigation -->
            <nav class="relative z-10 max-w-7xl mx-auto px-6 py-8 flex justify-between items-center animate-fade-in">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                        <x-lucide-graduation-cap class="w-6 h-6" />
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight text-slate-900">SMS<span class="text-indigo-600">Unified</span></span>
                </div>
                
                <div class="flex items-center gap-8">
                    @if (Route::has('login'))
                        <div class="flex gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn-primary">
                                    <x-lucide-layout-dashboard class="w-4 h-4" />
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-slate-600 font-semibold hover:text-indigo-600 transition-colors">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn-primary">Get Started</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </nav>

            <!-- Hero Section -->
            <main class="relative z-10 max-w-7xl mx-auto px-6 pt-20 pb-32 grid lg:grid-cols-2 gap-16 items-center">
                <div class="animate-slide-in">
                    <span class="inline-block px-4 py-2 bg-indigo-50 text-indigo-600 rounded-full text-sm font-bold mb-6">
                        The Future of Education Management
                    </span>
                    <h1 class="text-6xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1] mb-8">
                        Manage your school with <span class="text-indigo-600">Confidence.</span>
                    </h1>
                    <p class="text-xl text-slate-600 leading-relaxed mb-10 max-w-lg">
                        A complete digital platform for managing academic, administrative, financial, and communication operations of educational institutions.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('register') }}" class="btn-primary text-lg px-8 py-4">
                            Start Free Trial
                            <x-lucide-arrow-right class="w-5 h-5" />
                        </a>
                        <a href="#features" class="px-8 py-4 bg-white text-slate-700 rounded-xl font-bold shadow-sm border border-slate-200 hover:bg-slate-50 transition-all">
                            Explore Features
                        </a>
                    </div>
                </div>

                <div class="relative animate-fade-in">
                    <div class="floating">
                        <div class="glass p-4 rounded-3xl shadow-2xl border border-white/40">
                            <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&q=80&w=1000" alt="Dashboard Preview" class="rounded-2xl shadow-inner">
                        </div>
                    </div>
                    <!-- Decorative Elements -->
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-gold-400/20 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-indigo-400/20 rounded-full blur-3xl"></div>
                </div>
            </main>

            <!-- Features Grid -->
            <section id="features" class="max-w-7xl mx-auto px-6 py-32">
                <div class="text-center mb-20">
                    <h2 class="text-4xl font-bold text-slate-900 mb-4">Everything you need to succeed</h2>
                    <p class="text-slate-600 max-w-2xl mx-auto">Powerful modules designed to streamline every aspect of your educational institution.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="card">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                            <x-lucide-users class="w-6 h-6" />
                        </div>
                        <h3 class="text-xl font-bold mb-3">Student Management</h3>
                        <p class="text-slate-600">Complete student lifecycle management from registration to graduation.</p>
                    </div>

                    <div class="card">
                        <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center mb-6">
                            <x-lucide-book-open class="w-6 h-6" />
                        </div>
                        <h3 class="text-xl font-bold mb-3">Academic Excellence</h3>
                        <p class="text-slate-600">Manage classes, sections, and subjects with ease and precision.</p>
                    </div>

                    <div class="card">
                        <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center mb-6">
                            <x-lucide-wallet class="w-6 h-6" />
                        </div>
                        <h3 class="text-xl font-bold mb-3">Financial Control</h3>
                        <p class="text-slate-600">Automated fee collection, salary processing, and expense tracking.</p>
                    </div>

                    <div class="card">
                        <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center mb-6">
                            <x-lucide-clipboard-check class="w-6 h-6" />
                        </div>
                        <h3 class="text-xl font-bold mb-3">Attendance Tracking</h3>
                        <p class="text-slate-600">Real-time attendance for students and staff with detailed reporting.</p>
                    </div>

                    <div class="card">
                        <div class="w-12 h-12 bg-red-100 text-red-600 rounded-xl flex items-center justify-center mb-6">
                            <x-lucide-file-text class="w-6 h-6" />
                        </div>
                        <h3 class="text-xl font-bold mb-3">Exam & Results</h3>
                        <p class="text-slate-600">Create exams, enter marks, and generate automated report cards.</p>
                    </div>

                    <div class="card">
                        <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center mb-6">
                            <x-lucide-bell class="w-6 h-6" />
                        </div>
                        <h3 class="text-xl font-bold mb-3">Smart Notifications</h3>
                        <p class="text-slate-600">Keep parents and students informed with instant alerts and updates.</p>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="bg-white border-t border-slate-200 py-12">
                <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-8">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white">
                            <x-lucide-graduation-cap class="w-5 h-5" />
                        </div>
                        <span class="text-xl font-bold tracking-tight text-slate-900">SMS Unified</span>
                    </div>
                    <p class="text-slate-500 text-sm">© 2026 Unified School Management System. All rights reserved.</p>
                    <div class="flex gap-6">
                        <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><x-lucide-twitter class="w-5 h-5" /></a>
                        <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><x-lucide-facebook class="w-5 h-5" /></a>
                        <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><x-lucide-linkedin class="w-5 h-5" /></a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
