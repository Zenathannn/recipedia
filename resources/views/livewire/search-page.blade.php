<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Cari Resep</h1>
            <p class="text-gray-600 mt-2">Temukan resep favorit dari ribuan koleksi</p>
        </div>

        <!-- Search & Filter Section -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">

            <!-- Search Bar -->
            <div class="mb-6">
                <div class="relative">
                    <input
                        wire:model.live.debounce.300ms="search"
                        type="text"
                        placeholder="Cari resep..."
                        class="w-full pl-12 pr-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200">
                    <svg class="absolute left-4 top-3.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <!-- Filters -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">

                <!-- Category Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select wire:model.live="selectedCategory" class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->slug }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Difficulty Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kesulitan</label>
                    <select wire:model.live="selectedDifficulty" class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        <option value="">Semua Tingkat</option>
                        <option value="easy">Mudah</option>
                        <option value="medium">Sedang</option>
                        <option value="hard">Sulit</option>
                    </select>
                </div>

                <!-- Sort -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutkan</label>
                    <select wire:model.live="sortBy" class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        <option value="latest">Terbaru</option>
                        <option value="popular">Populer</option>
                        <option value="rating">Rating Tertinggi</option>
                    </select>
                </div>

                <!-- Reset Button -->
                <div class="flex items-end">
                    <button wire:click="resetFilters" class="w-full py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        🔄 Reset Filter
                    </button>
                </div>
            </div>

            <!-- Tags Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tag:</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                    <button
                        wire:click="toggleTag({{ $tag->id }})"
                        class="px-3 py-1 rounded-full text-sm transition
                            {{ in_array($tag->id, $selectedTags) 
                                ? 'bg-orange-600 text-white' 
                                : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        {{ $tag->name }}
                        @if(in_array($tag->id, $selectedTags))
                        ✓
                        @endif
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Results Count -->
        <div class="mb-4 text-gray-600">
            Menampilkan {{ $recipes->total() }} resep
        </div>

        <!-- Recipes Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($recipes as $recipe)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="{{ $recipe->imageUrl() }}" alt="{{ $recipe->title }}" class="w-full h-48 object-cover">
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
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($recipe->description, 80) }}</p>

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

                    <a href="{{ route('recipe.detail', $recipe->slug) }}" class="block mt-4 text-center bg-orange-600 text-white py-2 rounded-lg hover:bg-orange-700 transition">
                        Lihat Resep
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-4 text-center py-12">
                <div class="text-6xl mb-4">🔍</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak ada resep ditemukan</h3>
                <p class="text-gray-600">Coba ubah kata kunci atau filter pencarian</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $recipes->links() }}
        </div>
    </div>
</div>