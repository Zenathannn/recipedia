<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center">
                        <span class="text-xl ">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chef-hat-icon lucide-chef-hat text-white">
                                <path d="M17 21a1 1 0 0 0 1-1v-5.35c0-.457.316-.844.727-1.041a4 4 0 0 0-2.134-7.589 5 5 0 0 0-9.186 0 4 4 0 0 0-2.134 7.588c.411.198.727.585.727 1.041V20a1 1 0 0 0 1 1Z" />
                                <path d="M6 17h12" />
                            </svg>
                        </span>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">Recipedia</span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden sm:flex sm:items-center sm:space-x-6">
                <a href="{{ route('home') }}" wire:navigate class="text-gray-600 hover:text-orange-600 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'text-orange-600' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('search') }}" wire:navigate class="text-gray-600 hover:text-orange-600 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('search') ? 'text-orange-600' : '' }}">
                    Cari Resep
                </a>

                <!-- ✅ TAMBAHKAN INI -->
                <a href="{{ route('contact') }}" wire:navigate class="text-gray-600 hover:text-orange-600 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('contact') ? 'text-orange-600' : '' }}">
                    Hubungi Kami
                </a>

                @auth
                <a href="{{ route('favorites') }}" wire:navigate class="text-gray-600 hover:text-orange-600 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('favorites') ? 'text-orange-600' : '' }}">
                    ❤️ Favorit
                </a>

                @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" wire:navigate class="text-red-600 hover:text-red-700 px-3 py-2 rounded-md text-sm font-medium">
                    🔧 Admin
                </a>
                @endif

                <!-- Profile Dropdown -->
                <div class="relative ml-3" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-orange-600 focus:outline-none">
                        <img src="{{ Auth::user()->avatarUrl() }}" class="h-8 w-8 rounded-full object-cover">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                        <a href="{{ route('profile') }}" wire:navigate class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            👤 Profil Saya
                        </a>
                        <a href="{{ route('my-recipes') }}" wire:navigate class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            🍳 Resep Saya
                        </a>
                        <a href="{{ route('recipe.create') }}" wire:navigate class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            ➕ Upload Resep
                        </a>
                        <button wire:click="logout" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                            🚪 Keluar
                        </button>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" wire:navigate class="text-orange-600 hover:text-orange-700 font-medium">
                    Masuk
                </a>
                <a href="{{ route('register') }}" wire:navigate class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg font-medium transition">
                    Daftar
                </a>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="text-gray-600 hover:text-gray-900 focus:outline-none p-2">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="sm:hidden bg-white border-t">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}" wire:navigate class="block pl-3 pr-4 py-2 text-base font-medium {{ request()->routeIs('home') ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:text-orange-600 hover:bg-gray-50' }}">
                Beranda
            </a>
            <a href="{{ route('search') }}" wire:navigate class="block pl-3 pr-4 py-2 text-base font-medium {{ request()->routeIs('search') ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:text-orange-600 hover:bg-gray-50' }}">
                Cari Resep
            </a>

            <!-- ✅ TAMBAHKAN INI JUGA -->
            <a href="{{ route('contact') }}" wire:navigate class="block pl-3 pr-4 py-2 text-base font-medium {{ request()->routeIs('contact') ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:text-orange-600 hover:bg-gray-50' }}">
                Hubungi Kami
            </a>

            @auth
            <a href="{{ route('favorites') }}" wire:navigate class="block pl-3 pr-4 py-2 text-base font-medium {{ request()->routeIs('favorites') ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:text-orange-600 hover:bg-gray-50' }}">
                Favorit
            </a>
            <a href="{{ route('profile') }}" wire:navigate class="block pl-3 pr-4 py-2 text-base font-medium {{ request()->routeIs('profile') ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:text-orange-600 hover:bg-gray-50' }}">
                Profil
            </a>
            <a href="{{ route('my-recipes') }}" wire:navigate class="block pl-3 pr-4 py-2 text-base font-medium {{ request()->routeIs('my-recipes') ? 'text-orange-600 bg-orange-50' : 'text-gray-600 hover:text-orange-600 hover:bg-gray-50' }}">
                Resep Saya
            </a>
            @else
            <a href="{{ route('login') }}" wire:navigate class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-orange-600 hover:bg-gray-50">
                Masuk
            </a>
            <a href="{{ route('register') }}" wire:navigate class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600 hover:text-orange-600 hover:bg-gray-50">
                Daftar
            </a>
            @endauth
        </div>
    </div>
</nav>