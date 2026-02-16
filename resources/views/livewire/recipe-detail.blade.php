<div class="min-h-screen bg-gray-50 pb-12">

    <!-- Hero Image -->
    <div class="relative h-96 w-full">
        <img src="{{ $recipe->imageUrl() }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>

        <div class="absolute bottom-0 left-0 right-0 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex items-center gap-3 mb-3">
                    <span class="bg-orange-500 text-white px-3 py-1 rounded-full text-sm">
                        {{ $recipe->category->name }}
                    </span>
                    <span class="text-white/80 text-sm">
                        {{ $recipe->created_at->format('d M Y') }}
                    </span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">{{ $recipe->title }}</h1>

                <div class="flex items-center gap-6 text-white">
                    <div class="flex items-center gap-2">
                        <img src="{{ $recipe->user->avatarUrl() }}" class="w-10 h-10 rounded-full">
                        <span>{{ $recipe->user->name }}</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <span>⭐</span>
                        <span>{{ number_format($recipe->averageRating(), 1) }}</span>
                        <span class="text-white/60">({{ $recipe->ratings->count() }} rating)</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <span>👁️</span>
                        <span>{{ $recipe->view_count }} views</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Quick Info -->
                <div class="bg-white rounded-xl shadow-lg p-6 flex justify-around">
                    <div class="text-center">
                        <div class="text-3xl mb-1">⏱️</div>
                        <div class="text-sm text-gray-600">Waktu</div>
                        <div class="font-semibold">{{ $recipe->cooking_time }} menit</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl mb-1">🍽️</div>
                        <div class="text-sm text-gray-600">Porsi</div>
                        <div class="font-semibold">{{ $recipe->servings }} orang</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl mb-1">📊</div>
                        <div class="text-sm text-gray-600">Kesulitan</div>
                        <div class="font-semibold">{{ $recipe->difficultyLabel() }}</div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Tentang Resep</h2>
                    <p class="text-gray-700 leading-relaxed">{{ $recipe->description }}</p>
                </div>

                <!-- Ingredients -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">📝 Bahan-bahan</h2>
                    <ul class="space-y-3">
                        @foreach($recipe->ingredients as $ingredient)
                        <li class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                            <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                            <span class="font-medium">{{ $ingredient->amount }} {{ $ingredient->unit }}</span>
                            <span class="text-gray-700">{{ $ingredient->ingredient_name }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Tools -->
                @if($recipe->tools->count() > 0)
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">🔧 Alat-alat</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($recipe->tools as $tool)
                        <span class="bg-gray-100 px-4 py-2 rounded-full text-gray-700">
                            {{ $tool->tool_name }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Steps -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">👨‍🍳 Langkah-langkah</h2>
                    <div class="space-y-6">
                        @foreach($recipe->steps as $step)
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-orange-500 text-white rounded-full flex items-center justify-center font-bold">
                                    {{ $step->step_number }}
                                </div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-700 mb-3">{{ $step->description }}</p>
                                @if($step->image)
                                <img src="{{ $step->imageUrl() }}" class="rounded-lg max-w-md">
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tags -->
                @if($recipe->tags->count() > 0)
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">🏷️ Tags</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($recipe->tags as $tag)
                        <a href="{{ route('search', ['tag' => $tag->slug]) }}"
                            class="bg-orange-100 text-orange-800 px-4 py-2 rounded-full hover:bg-orange-200 transition">
                            #{{ $tag->name }}
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Ratings & Reviews -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">⭐ Rating & Review</h2>

                    @if($recipe->ratings->count() > 0)
                    <div class="space-y-4">
                        @foreach($recipe->ratings->take(5) as $rating)
                        <div class="border-b pb-4">
                            <div class="flex items-center gap-3 mb-2">
                                <img src="{{ $rating->user->avatarUrl() }}" class="w-8 h-8 rounded-full">
                                <span class="font-medium">{{ $rating->user->name }}</span>
                                <div class="flex text-yellow-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $rating->rating ? '★' : '☆' }}</span>
                                        @endfor
                                </div>
                            </div>
                            <p class="text-gray-700">{{ $rating->review }}</p>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-gray-500">Belum ada rating. Jadilah yang pertama!</p>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">

                <!-- Author Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <img src="{{ $recipe->user->avatarUrl() }}" class="w-20 h-20 rounded-full mx-auto mb-3">
                    <h3 class="font-bold text-lg">{{ $recipe->user->name }}</h3>
                    <p class="text-gray-600 text-sm mb-3">{{ Str::limit($recipe->user->bio, 100) }}</p>
                    <a href="{{ route('search', ['user' => $recipe->user->id]) }}"
                        class="text-orange-600 hover:text-orange-700 font-medium">
                        Lihat Resep Lainnya →
                    </a>
                </div>

                <!-- Related Recipes -->
                @if($relatedRecipes->count() > 0)
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="font-bold text-lg mb-4">Resep Serupa</h3>
                    <div class="space-y-4">
                        @foreach($relatedRecipes as $related)
                        <a href="{{ route('recipe.detail', $related->slug) }}" class="flex gap-3 group">
                            <img src="{{ $related->imageUrl() }}" class="w-20 h-20 rounded-lg object-cover">
                            <div>
                                <h4 class="font-medium group-hover:text-orange-600 transition line-clamp-2">
                                    {{ $related->title }}
                                </h4>
                                <span class="text-sm text-gray-500">{{ $related->cooking_time }} menit</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Actions -->
                @auth
                <div class="bg-white rounded-xl shadow-lg p-6 space-y-3">

                    @if(Auth::id() === $recipe->user_id)
                    <a href="{{ route('recipe.edit', $recipe->slug) }}"
                        class="block w-full text-center bg-orange-600 text-white py-3 rounded-lg hover:bg-orange-700 font-semibold">
                        ✏️ Edit Resep
                    </a>
                    @endif
                </div>
                @endauth
            </div>
        </div>
    </div>
</div>