<div class="p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Manajemen Resep</h1>
    </div>

    @if(session()->has('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    <!-- Filter Tabs -->
    <div class="flex gap-2 mb-6">
        <button wire:click="$set('statusFilter', 'all')"
            class="px-4 py-2 rounded-lg {{ $statusFilter === 'all' ? 'bg-gray-800 text-white' : 'bg-white text-gray-700' }}">
            Semua ({{ $stats['all'] }})
        </button>
        <button wire:click="$set('statusFilter', 'pending')"
            class="px-4 py-2 rounded-lg {{ $statusFilter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white text-gray-700' }}">
            Menunggu ({{ $stats['pending'] }})
        </button>
        <button wire:click="$set('statusFilter', 'approved')"
            class="px-4 py-2 rounded-lg {{ $statusFilter === 'approved' ? 'bg-green-500 text-white' : 'bg-white text-gray-700' }}">
            Disetujui ({{ $stats['approved'] }})
        </button>
        <button wire:click="$set('statusFilter', 'rejected')"
            class="px-4 py-2 rounded-lg {{ $statusFilter === 'rejected' ? 'bg-red-500 text-white' : 'bg-white text-gray-700' }}">
            Ditolak ({{ $stats['rejected'] }})
        </button>
    </div>

    <!-- Search -->
    <div class="mb-6">
        <input type="text" wire:model.live.debounce.300ms="search"
            placeholder="Cari resep..."
            class="w-full max-w-md px-4 py-2 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-orange-500">
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Resep</th>
                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Pembuat</th>
                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Status</th>
                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Tanggal</th>
                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recipes as $recipe)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $recipe->imageUrl() }}" class="w-16 h-16 rounded-lg object-cover">
                            <div>
                                <p class="font-semibold">{{ Str::limit($recipe->title, 40) }}</p>
                                <p class="text-sm text-gray-500">{{ $recipe->category->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ $recipe->user->avatarUrl() }}" class="w-8 h-8 rounded-full">
                            <span>{{ $recipe->user->name }}</span>
                        </div>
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
                        {{ $recipe->created_at->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('recipe.detail', $recipe->slug) }}" target="_blank" class="text-blue-600 hover:text-blue-800" title="Lihat">
                                👁️
                            </a>

                            @if($recipe->status === 'pending')
                            <button wire:click="approve({{ $recipe->id }})" class="text-green-600 hover:text-green-800" title="Setujui">
                                ✓
                            </button>
                            <button wire:click="openRejectModal({{ $recipe->id }})" class="text-red-600 hover:text-red-800" title="Tolak">
                                ✕
                            </button>
                            @endif

                            <button wire:click="deleteRecipe({{ $recipe->id }})"
                                wire:confirm="Yakin ingin menghapus resep ini?"
                                class="text-gray-600 hover:text-gray-800" title="Hapus">
                                🗑️
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        Tidak ada resep ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t">
            {{ $recipes->links() }}
        </div>
    </div>

    <!-- Reject Modal -->
    @if($showModal)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="text-xl font-bold mb-4">Tolak Resep</h3>
            <p class="text-gray-600 mb-4">Berikan alasan penolakan:</p>

            <textarea wire:model="rejectionReason" rows="3"
                class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 mb-4"
                placeholder="Alasan penolakan..."></textarea>
            @error('rejectionReason') <p class="text-red-500 text-sm mb-2">{{ $message }}</p> @enderror

            <div class="flex gap-3">
                <button wire:click="$set('showModal', false)" class="flex-1 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Batal
                </button>
                <button wire:click="reject({{ $selectedRecipe }})" class="flex-1 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Tolak Resep
                </button>
            </div>
        </div>
    </div>
    @endif
</div>