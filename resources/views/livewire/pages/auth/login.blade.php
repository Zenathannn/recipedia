<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        if (auth()->user()->isAdmin()) {
            $this->redirectIntended(default: route('admin.dashboard', absolute: false), navigate: true);
        } else {
            $this->redirectIntended(default: route('home', absolute: false), navigate: true);
        }
    }
}; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-recipedia py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full mx-auto">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="mx-auto h-16 w-16 bg-[#f97316] rounded-full flex items-center justify-center mb-4">
                <span class="text-3xl">🍳</span>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Recipedia</h2>
            <p class="mt-2 text-gray-600">Masuk untuk menjelajahi resep</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="login" class="space-y-6">
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                    Email
                </label>
                <input
                    wire:model="form.email"
                    id="email"
                    type="email"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full rounded-lg border-gray-300 border px-3 py-2 mt-1 focus:border-[#f97316] focus:ring-[#f97316] focus:outline-none focus:ring-2"
                    placeholder="nama@email.com">
                @error('form.email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Password
                </label>
                <input
                    wire:model="form.password"
                    id="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border-gray-300 border px-3 py-2 mt-1 focus:border-[#f97316] focus:ring-[#f97316] focus:outline-none focus:ring-2"
                    placeholder="••••••••">
                @error('form.password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <input
                        wire:model="form.remember"
                        type="checkbox"
                        class="rounded border-gray-300 text-[#f97316] focus:ring-[#f97316]">
                    <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-[#f97316] hover:text-[#ea580c]">
                    Lupa password?
                </a>
                @endif
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold py-3 rounded-lg transition flex justify-center items-center gap-2">
                <span wire:loading.remove wire:target="login">Masuk</span>
                <span wire:loading wire:target="login">Memuat...</span>
                <svg wire:loading.remove wire:target="login" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <!-- Register Link -->
        <p class="mt-6 text-center text-sm text-gray-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-[#f97316] hover:text-[#ea580c]">
                Daftar sekarang
            </a>
        </p>
    </div>
</div>