<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Upload Resep Baru</h1>
            <p class="text-gray-600 mt-2">Bagikan resep andalanmu dengan komunitas</p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                @for($i = 1; $i <= $totalSteps; $i++)
                    <div class="flex items-center">
                    <button wire:click="goToStep({{ $i }})"
                        class="w-10 h-10 rounded-full flex items-center justify-center font-semibold transition
                                {{ $currentStep >= $i ? 'bg-orange-600 text-white' : 'bg-gray-200 text-gray-600' }}
                                {{ $currentStep > $i ? 'cursor-pointer' : 'cursor-default' }}">
                        {{ $i }}
                    </button>
                    @if($i < $totalSteps)
                        <div class="w-24 h-1 mx-2 {{ $currentStep > $i ? 'bg-orange-600' : 'bg-gray-200' }}">
            </div>
            @endif
        </div>
        @endfor
    </div>
    <div class="flex justify-between mt-2 text-sm text-gray-600">
        <span>Info Dasar</span>
        <span>Bahan</span>
        <span>Langkah</span>
        <span>Tag</span>
    </div>
</div>

<!-- Form Card -->
<div class="bg-white rounded-2xl shadow-lg p-8">

    <!-- STEP 1: Basic Info -->
    @if($currentStep === 1)
    <div class="space-y-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Dasar</h2>

        <!-- Title -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Resep</label>
            <input type="text" wire:model="title"
                class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                placeholder="Contoh: Nasi Goreng Spesial">
            @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Category -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
            <select wire:model="category_id"
                class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                <option value="">Pilih Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea wire:model="description" rows="4"
                class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                placeholder="Ceritakan tentang resep ini..."></textarea>
            @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Image Upload -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Masakan</label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-orange-500 transition">
                <div class="space-y-1 text-center">
                    @if($image)
                    <img src="{{ $image->temporaryUrl() }}" class="mx-auto h-48 object-cover rounded-lg">
                    @else
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    @endif
                    <div class="flex text-sm text-gray-600">
                        <label class="relative cursor-pointer bg-white rounded-md font-medium text-orange-600 hover:text-orange-500">
                            <span>Upload gambar</span>
                            <input type="file" wire:model="image" class="sr-only" accept="image/*">
                        </label>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG, WEBP up to 5MB</p>
                </div>
            </div>
            @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Cooking Info -->
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Waktu (menit)</label>
                <input type="number" wire:model="cooking_time"
                    class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                    placeholder="30">
                @error('cooking_time') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Porsi</label>
                <input type="number" wire:model="servings"
                    class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                    placeholder="2">
                @error('servings') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kesulitan</label>
                <select wire:model="difficulty"
                    class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                    <option value="easy">Mudah</option>
                    <option value="medium">Sedang</option>
                    <option value="hard">Sulit</option>
                </select>
            </div>
        </div>
    </div>
    @endif

    <!-- STEP 2: Ingredients -->
    @if($currentStep === 2)
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-900">Bahan-bahan</h2>
            <button type="button" wire:click="addIngredient"
                class="text-orange-600 hover:text-orange-700 font-medium flex items-center gap-1">
                <span>+</span> Tambah Bahan
            </button>
        </div>

        @foreach($ingredients as $index => $ingredient)
        <div class="flex gap-3 items-start bg-gray-50 p-4 rounded-lg">
            <div class="flex-1">
                <input type="text" wire:model="ingredients.{{ $index }}.name"
                    placeholder="Nama bahan (contoh: Ayam)"
                    class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 mb-2">
            </div>
            <div class="w-24">
                <input type="number" step="0.1" wire:model="ingredients.{{ $index }}.amount"
                    placeholder="Jumlah"
                    class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
            </div>
            <div class="w-32">
                <input type="text" wire:model="ingredients.{{ $index }}.unit"
                    placeholder="Satuan"
                    class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
            </div>
            @if(count($ingredients) > 1)
            <button type="button" wire:click="removeIngredient({{ $index }})"
                class="text-red-500 hover:text-red-700">
                🗑️
            </button>
            @endif
        </div>
        @error("ingredients.{$index}.name") <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        @endforeach
    </div>
    @endif

    <!-- STEP 3: Tools & Steps -->
    @if($currentStep === 3)
    <div class="space-y-8">
        <!-- Tools -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Alat-alat</h2>
                <button type="button" wire:click="addTool"
                    class="text-orange-600 hover:text-orange-700 font-medium flex items-center gap-1">
                    <span>+</span> Tambah Alat
                </button>
            </div>
            @foreach($tools as $index => $tool)
            <div class="flex gap-3 mb-3">
                <input type="text" wire:model="tools.{{ $index }}.name"
                    placeholder="Contoh: Wajan, Blender"
                    class="flex-1 rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                @if(count($tools) > 1)
                <button type="button" wire:click="removeTool({{ $index }})"
                    class="text-red-500 hover:text-red-700">🗑️</button>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Steps -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Langkah-langkah</h2>
                <button type="button" wire:click="addStep"
                    class="text-orange-600 hover:text-orange-700 font-medium flex items-center gap-1">
                    <span>+</span> Tambah Langkah
                </button>
            </div>

            @foreach($steps as $index => $step)
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
                <div class="flex items-center gap-2 mb-3">
                    <span class="bg-orange-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">
                        {{ $index + 1 }}
                    </span>
                    <span class="font-medium text-gray-700">Langkah {{ $index + 1 }}</span>
                    @if(count($steps) > 1)
                    <button type="button" wire:click="removeStep({{ $index }})"
                        class="text-red-500 hover:text-red-700 ml-auto">🗑️</button>
                    @endif
                </div>

                <textarea wire:model="steps.{{ $index }}.description" rows="3"
                    placeholder="Jelaskan langkah ini..."
                    class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 mb-3"></textarea>
                @error("steps.{$index}.description") <p class="text-red-500 text-sm mb-2">{{ $message }}</p> @enderror

                <!-- Step Image (Optional) -->
                <div class="flex items-center gap-3">
                    <input type="file" wire:model="steps.{{ $index }}.image" accept="image/*" class="text-sm">
                    @if(isset($step['image']) && $step['image'])
                    <img src="{{ $step['image']->temporaryUrl() }}" class="h-16 w-16 object-cover rounded">
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- STEP 4: Tags -->
    @if($currentStep === 4)
    <div class="space-y-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Tag Resep</h2>
        <p class="text-gray-600 mb-4">Pilih tag yang sesuai dengan resep Anda</p>

        <!-- Search Tags -->
        <input type="text" wire:model.live="searchTag"
            placeholder="Cari tag..."
            class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 mb-4">

        <!-- Tag Cloud -->
        <div class="flex flex-wrap gap-2">
            @foreach($tags as $tag)
            <button type="button"
                wire:click="toggleTag({{ $tag->id }})"
                class="px-4 py-2 rounded-full text-sm font-medium transition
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

        @if(empty($selectedTags))
        <p class="text-sm text-gray-500 mt-4">*Tag opsional, tapi membantu resep ditemukan</p>
        @else
        <p class="text-sm text-orange-600 mt-4">{{ count($selectedTags) }} tag dipilih</p>
        @endif
    </div>
    @endif

    <!-- Navigation Buttons -->
    <div class="flex justify-between mt-8 pt-6 border-t">
        @if($currentStep > 1)
        <button type="button" wire:click="previousStep"
            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
            ← Sebelumnya
        </button>
        @else
        <div></div>
        @endif

        @if($currentStep < $totalSteps)
            <button type="button" wire:click="nextStep"
            class="px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 flex items-center gap-2">
            Selanjutnya →
            <span wire:loading wire:target="nextStep" class="animate-spin">⟳</span>
            </button>
            @else
            <button type="button" wire:click="save"
                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center gap-2">
                <span wire:loading.remove wire:target="save">✓ Simpan Resep</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>
            @endif
    </div>
</div>
</div>
</div>