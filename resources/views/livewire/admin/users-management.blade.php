<div class="p-6">

    <h1 class="text-3xl font-bold text-gray-900 mb-6">Manajemen User</h1>

    @if(session()->has('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    @if(session()->has('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        {{ session('error') }}
    </div>
    @endif

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <div class="text-2xl font-bold">{{ $stats['total'] }}</div>
            <div class="text-sm text-gray-600">Total</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <div class="text-2xl font-bold text-red-600">{{ $stats['admin'] }}</div>
            <div class="text-sm text-gray-600">Admin</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <div class="text-2xl font-bold text-green-600">{{ $stats['user'] }}</div>
            <div class="text-sm text-gray-600">User</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <div class="text-2xl font-bold text-yellow-600">{{ $stats['inactive'] }}</div>
            <div class="text-sm text-gray-600">Nonaktif</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex gap-4 mb-6">
        <input type="text" wire:model.live.debounce.300ms="search"
            placeholder="Cari user..."
            class="flex-1 max-w-md px-4 py-2 rounded-lg border border-gray-300">

        <select wire:model.live="roleFilter" class="px-4 py-2 rounded-lg border border-gray-300">
            <option value="all">Semua Role</option>
            <option value="admin">Admin</option>
            <option value="user">User</option>
        </select>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">User</th>
                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Role</th>
                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Status</th>
                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Bergabung</th>
                    <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($users as $user)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $user->avatarUrl() }}" class="w-12 h-12 rounded-full">
                            <div>
                                <p class="font-semibold">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm {{ $user->isAdmin() ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            {{ $user->role->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->is_active)
                        <span class="text-green-600">● Aktif</span>
                        @else
                        <span class="text-red-600">● Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            @if($user->id !== auth()->id())
                            <button wire:click="toggleActive({{ $user->id }})"
                                class="{{ $user->is_active ? 'text-yellow-600' : 'text-green-600' }} hover:underline"
                                title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                {{ $user->is_active ? '🚫' : '✓' }}
                            </button>
                            <button wire:click="deleteUser({{ $user->id }})"
                                wire:confirm="Yakin ingin menghapus user ini?"
                                class="text-red-600 hover:text-red-800" title="Hapus">
                                🗑️
                            </button>
                            @else
                            <span class="text-gray-400">(Anda)</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        Tidak ada user ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t">
            {{ $users->links() }}
        </div>
    </div>
</div>