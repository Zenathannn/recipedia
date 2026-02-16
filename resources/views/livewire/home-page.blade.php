<div>
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-orange-500 to-red-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4">Temukan Resep Favoritmu</h1>
            <p class="text-xl mb-8">Ribuan resep masakan dari komunitas kami</p>

            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto">
                <input
                    type="text"
                    placeholder="Cari resep..."
                    class="w-full px-6 py-4 rounded-full text-gray-900 focus:outline-none focus:ring-4 focus:ring-orange-300">
            </div>
        </div>
    </div>

    <!-- Categories -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <h2 class="text-3xl font-bold mb-6 text-gray-900">Kategori</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4">
            @foreach($categories as $category)
            <a href="{{ route('search', ['category' => $category->slug]) }}"
                class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center group">
                <div class="text-3xl mb-2 group-hover:scale-110 transition">🍽️</div>
                <div class="font-semibold text-gray-900">{{ $category->name }}</div>
                <div class="text-gray-500 text-sm">{{ $category->recipes_count }} resep</div>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Featured Recipes -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-900">Resep Terbaru</h2>
            <a href="{{ route('search') }}" class="text-orange-600 hover:text-orange-700 font-medium">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredRecipes as $recipe)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="{{ $recipe->imageUrl() }}"
                        alt="{{ $recipe->title }}"
                        class="w-full h-48 object-cover">
                    <span class="absolute bottom-2 left-2 bg-black/50 text-white px-2 py-1 rounded text-sm">
                        ⏱️ {{ $recipe->cooking_time }} menit
                    </span>
                </div>

                <div class="p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded-full">
                            {{ $recipe->category->name }}
                        </span>
                        <span class="text-gray-500 text-sm">• {{ $recipe->difficultyLabel() }}</span>
                    </div>

                    <h3 class="font-bold text-lg mb-2 line-clamp-2">{{ $recipe->title }}</h3>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <img src="{{ $recipe->user->avatarUrl() }}" class="w-6 h-6 rounded-full">
                            <span class="text-sm text-gray-600">{{ Str::limit($recipe->user->name, 10) }}</span>
                        </div>
                        <div class="flex items-center gap-1 text-yellow-500">
                            <span>★</span>
                            <span class="text-sm font-semibold">{{ number_format($recipe->averageRating(), 1) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('recipe.detail', $recipe->slug) }}"
                        class="block mt-4 text-center bg-orange-600 text-white py-2 rounded-lg hover:bg-orange-700 transition">
                        Lihat Resep
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-4 text-center py-12">
                <p class="text-gray-500">Belum ada resep yang disetujui.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Upload CTA -->
    <div class="bg-orange-50 py-16 mt-12">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4 text-gray-900">Punya Resep Andalan?</h2>
            <p class="text-gray-600 mb-6">Bagikan resep terbaikmu dengan komunitas Recipedia</p>
            @auth
            <a href="{{ route('recipe.create') }}"
                class="bg-orange-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-orange-700 transition inline-block">
                ➕ Upload Resep Sekarang
            </a>
            @else
            <a href="{{ route('register') }}"
                class="bg-orange-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-orange-700 transition inline-block">
                🚀 Daftar Sekarang
            </a>
            @endauth
        </div>
    </div>
</div>