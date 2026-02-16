<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Recipedia' }} - Temukan Resep Favoritmu</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="font-sans antialiased bg-gray-50">

    <!-- Navigation -->
    @if(isset($fullPage) && $fullPage)
    {{-- No navigation for full page --}}
    @else
    <livewire:layout.navigation />
    @endif

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    @if(!isset($hideFooter) || !$hideFooter)
    <footer class="bg-gray-800 text-white mt-20 py-10">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex items-center justify-center gap-2 mb-4">
                <span class="text-2xl">🍳</span>
                <span class="text-xl font-bold">Recipedia</span>
            </div>
            <p class="text-gray-400">&copy; 2025 Recipedia. Dibuat dengan ❤️ untuk pecinta masak.</p>
        </div>
    </footer>
    @endif

    @livewireScripts
</body>

</html>