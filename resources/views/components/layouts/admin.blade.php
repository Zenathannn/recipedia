<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin - {{ config('app.name', 'Recipedia') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased bg-gray-100">

    <div class="flex h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white flex-shrink-0">
            <div class="p-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-xl font-bold">
                    <span>🍳</span>
                    <span>Admin Panel</span>
                </a>
            </div>

            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}"
                    class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 border-l-4 border-orange-500' : '' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('admin.recipes') }}"
                    class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.recipes') ? 'bg-gray-700 border-l-4 border-orange-500' : '' }}">
                    🍽️ Manajemen Resep
                </a>
                <a href="{{ route('admin.users') }}"
                    class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.users') ? 'bg-gray-700 border-l-4 border-orange-500' : '' }}">
                    👥 Manajemen User
                </a>
                <a href="{{ route('admin.messages') }}"
                    class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('admin.messages') ? 'bg-gray-700 border-l-4 border-orange-500' : '' }}">
                    ✉️ Pesan Kontak
                </a>
            </nav>

            <div class="absolute bottom-0 w-64 p-6 border-t border-gray-700">
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ Auth::user()->avatarUrl() }}" class="w-10 h-10 rounded-full">
                    <div>
                        <p class="font-medium">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-400">Administrator</p>
                    </div>
                </div>
                <a href="{{ route('home') }}" class="block text-gray-400 hover:text-white mb-2">
                    ← Kembali ke Website
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300">
                        🚪 Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>

</html>