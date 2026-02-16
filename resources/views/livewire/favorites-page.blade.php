<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Resep Favorit ❤️</h1>
            <p class="text-gray-600 mt-2">Koleksi resep yang Anda simpan</p>
        </div>

        <!-- Favorites Grid -->
        @if($favorites->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($favorites as $favorite)
            @php $recipe = $favorite->recipe; @endphp
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="{{ $recipe->imageUrl() }}" alt="{{ $recipe->title }}" class="w-full h-48 object-cover">
                    <button wire:click="removeFavorite({{ $favorite->id }})" class="absolute top-2 right-2 bg-red-500 text-white p-2 rounded-full hover:bg-red-600">
                        ❤️
                    </button>
                </div>

                <div class="p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded-full">
                            {{ $recipe->category->name }}
                        </span>
                    </div>

                    <h3 class="font-bold text-lg mb-2">{{ $recipe->title }}</h3>

                    <a href="{{ route('recipe.detail', $recipe->slug) }}" class="block text-center bg-orange-600 text-white py-2 rounded-lg hover:bg-orange-700">
                        Lihat Resep
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $favorites->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <div class="text-6xl mb-4">💔</div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada favorit</h3>
            <p class="text-gray-600 mb-6">Simpan resep yang Anda sukai untuk melihatnya di sini</p>
            <a href="{{ route('search') }}" class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700">
                Jelajahi Resep
            </a>
        </div>
        @endif
    </div>
</div>