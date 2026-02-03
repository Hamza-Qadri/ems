<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="space-y-6">
    <div class="text-center mb-8 animate-slide-in">
        <h2 class="text-3xl font-bold text-white tracking-tight">Sign In</h2>
        <p class="mt-2 text-slate-400 text-sm">Please enter your details to sign in</p>
    </div>

    <x-auth-session-status class="mb-2 animate-slide-in delay-100" :status="session('status')" />

    <form wire:submit="login" method="POST" class="space-y-6">
        @csrf
        <div class="space-y-2 animate-slide-in delay-100">
            <label for="login" class="block text-xs font-medium text-slate-400 uppercase tracking-wider">Email or Username</label>
            <div class="relative group">
                <input
                    wire:model.live="form.login"
                    id="login"
                    class="auth-input block w-full py-3 text-sm focus:outline-none"
                    type="text"
                    name="login"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Enter your email"
                />
                <div class="absolute right-0 top-3 text-slate-500 group-hover:text-slate-300 transition-colors">
                    <x-lucide-mail class="w-5 h-5" />
                </div>
            </div>
            <x-input-error :messages="$errors->get('form.login')" class="mt-2" />
        </div>

        <div class="space-y-2 animate-slide-in delay-200">
            <div class="flex justify-between items-center">
                <label for="password" class="block text-xs font-medium text-slate-400 uppercase tracking-wider">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-indigo-400 hover:text-indigo-300 transition-colors" href="{{ route('password.request') }}" wire:navigate>
                        Forgot password?
                    </a>
                @endif
            </div>
            <div class="relative group">
                <input
                    wire:model.live="form.password"
                    id="password"
                    class="auth-input block w-full py-3 text-sm focus:outline-none"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                />
                <div class="absolute right-0 top-3 text-slate-500 group-hover:text-slate-300 transition-colors cursor-pointer">
                    <x-lucide-eye class="w-5 h-5" />
                </div>
            </div>
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <button
            type="submit"
            style="background: linear-gradient(90deg, #7c3aed 0%, #22d3ee 100%) !important; color: #ffffff !important; text-shadow: 0 1px 2px rgba(0,0,0,0.2);"
            class="auth-btn animate-slide-in delay-300 w-full py-3.5 px-4 rounded-xl text-white font-bold text-sm tracking-wide shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 uppercase flex items-center justify-center gap-2"
        >
            Sign In to Portal <x-lucide-arrow-right class="w-4 h-4" />
        </button>

        <div class="flex items-center animate-slide-in delay-400 justify-center">
            <input wire:model="form.remember" id="remember" type="checkbox" 
                class="w-4 h-4 rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500/30 focus:ring-2 transition-all duration-150">
            <label for="remember" class="ms-2 text-sm text-slate-400 cursor-pointer hover:text-slate-300 transition-colors">Remember me for 30 days</label>
        </div>

        <div class="mt-6 text-center text-sm text-slate-400 animate-slide-in delay-500">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-bold text-indigo-400 hover:text-indigo-300 transition-colors" wire:navigate>
                Create Account
            </a>
        </div>
    </form>
</div>
