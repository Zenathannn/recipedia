<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        event(new Registered($user));

        Auth::login($user);

        $this->redirect(route('home', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-recipedia py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full mx-auto">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="mx-auto h-16 w-16 bg-[#f97316] rounded-full flex items-center justify-center mb-4">
                <span class="text-3xl">👨‍🍳</span>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">Daftar Akun</h2>
            <p class="mt-2 text-gray-600">Bergabung dengan komunitas Recipedia</p>
        </div>

        <form wire:submit="register" class="space-y-5">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">
                    Nama Lengkap
                </label>
                <input
                    wire:model="name"
                    id="name"
                    type="text"
                    required
                    autofocus
                    autocomplete="name"
                    class="w-full rounded-lg border-gray-300 border px-3 py-2 mt-1 focus:border-[#f97316] focus:ring-[#f97316] focus:outline-none focus:ring-2"
                    placeholder="John Doe">
                @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">
                    Email
                </label>
                <input
                    wire:model="email"
                    id="email"
                    type="email"
                    required
                    autocomplete="email"
                    class="w-full rounded-lg border-gray-300 border px-3 py-2 mt-1 focus:border-[#f97316] focus:ring-[#f97316] focus:outline-none focus:ring-2"
                    placeholder="nama@email.com">
                @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Password
                </label>
                <input
                    wire:model="password"
                    id="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border-gray-300 border px-3 py-2 mt-1 focus:border-[#f97316] focus:ring-[#f97316] focus:outline-none focus:ring-2"
                    placeholder="Minimal 8 karakter">
                @error('password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Confirmation -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                    Konfirmasi Password
                </label>
                <input
                    wire:model="password_confirmation"
                    id="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border-gray-300 border px-3 py-2 mt-1 focus:border-[#f97316] focus:ring-[#f97316] focus:outline-none focus:ring-2"
                    placeholder="Ulangi password">
                @error('password_confirmation')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Terms -->
            <div class="flex items-start">
                <input
                    type="checkbox"
                    required
                    class="mt-1 rounded border-gray-300 text-[#f97316] focus:ring-[#f97316]">
                <span class="ml-2 text-sm text-gray-600">
                    Saya setuju dengan
                    <a href="#" class="text-[#f97316] hover:text-[#ea580c]">Syarat & Ketentuan</a>
                </span>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold py-3 rounded-lg transition flex justify-center items-center gap-2">
                <span wire:loading.remove wire:target="register">Daftar Sekarang</span>
                <span wire:loading wire:target="register">Mendaftar...</span>
                <svg wire:loading.remove wire:target="register" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </button>
        </form>

        <!-- Login Link -->
        <p class="mt-6 text-center text-sm text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-[#f97316] hover:text-[#ea580c]">
                Masuk di sini
            </a>
        </p>
    </div>
</div>