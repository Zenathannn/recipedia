<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Resep Saya 👨‍🍳</h1>
                <p class="text-gray-600 mt-2">Kelola resep yang telah Anda upload</p>
            </div>
            <a href="{{ route('recipe.create') }}" class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 font-semibold">
                ➕ Upload Resep Baru
            </a>
        </div>

        @if(session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow p-6 text-center cursor-pointer {{ $activeTab === 'all' ? 'ring-2 ring-orange-500' : '' }}" wire:click="$set('activeTab', 'all')">
                <div class="text-3xl font-bold text-gray-900">{{ $stats['total'] }}</div>
                <div class="text-gray-600">Total Resep</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 text-center cursor-pointer {{ $activeTab === 'pending' ? 'ring-2 ring-orange-500' : '' }}" wire:click="$set('activeTab', 'pending')">
                <div class="text-3xl font-bold text-yellow-600">{{ $stats['pending'] }}</div>
                <div class="text-gray-600">Menunggu</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 text-center cursor-pointer {{ $activeTab === 'approved' ? 'ring-2 ring-orange-500' : '' }}" wire:click="$set('activeTab', 'approved')">
                <div class="text-3xl font-bold text-green-600">{{ $stats['approved'] }}</div>
                <div class="text-gray-600">Disetujui</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 text-center cursor-pointer {{ $activeTab === 'rejected' ? 'ring-2 ring-orange-500' : '' }}" wire:click="$set('activeTab', 'rejected')">
                <div class="text-3xl font-bold text-red-600">{{ $stats['rejected'] }}</div>
                <div class="text-gray-600">Ditolak</div>
            </div>
        </div>

        <!-- Recipes List -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            @if($recipes->count() > 0)
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Resep</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Kategori</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Views</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($recipes as $recipe)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <img src="{{ $recipe->imageUrl() }}" class="w-16 h-16 rounded-lg object-cover">
                                <div>
                                    <div class="font-semibold text-gray-900">{{ $recipe->title }}</div>
                                    <div class="text-sm text-gray-500">{{ $recipe->created_at->format('d M Y') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm">
                                {{ $recipe->category->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($recipe->status === 'pending')
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">⏳ Menunggu</span>
                            @elseif($recipe->status === 'approved')
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">✅ Disetujui</span>
                            @else
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">❌ Ditolak</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $recipe->view_count }} views
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('recipe.detail', $recipe->slug) }}" class="text-blue-600 hover:text-blue-800" title="Lihat">
                                    👁️
                                </a>
                                <a href="{{ route('recipe.edit', $recipe->slug) }}" class="text-orange-600 hover:text-orange-800" title="Edit">
                                    ✏️
                                </a>
                                <button wire:click="deleteRecipe({{ $recipe->id }})"
                                    wire:confirm="Yakin ingin menghapus resep ini?"
                                    class="text-red-600 hover:text-red-800" title="Hapus">
                                    🗑️
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4 border-t">
                {{ $recipes->links() }}
            </div>
            @else
            <div class="text-center py-16">
                <div class="text-6xl mb-4">🍳</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada resep</h3>
                <p class="text-gray-600 mb-6">Mulai upload resep andalan Anda!</p>
                <a href="{{ route('recipe.create') }}" class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700">
                    Upload Resep Pertama
                </a>
            </div>
            @endif
        </div>
    </div>
</div>