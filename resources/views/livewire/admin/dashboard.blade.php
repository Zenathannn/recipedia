<div class="p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Dashboard Admin</h1>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <!-- Users -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Users</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                </div>
                <div class="text-4xl">👥</div>
            </div>
            <p class="text-green-600 text-sm mt-2">+{{ $stats['today_users'] }} hari ini</p>
        </div>

        <!-- Total Recipes -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Resep</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['total_recipes'] }}</p>
                </div>
                <div class="text-4xl">🍳</div>
            </div>
            <p class="text-green-600 text-sm mt-2">+{{ $stats['today_recipes'] }} hari ini</p>
        </div>

        <!-- Pending -->
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Menunggu Approval</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_recipes'] }}</p>
                </div>
                <div class="text-4xl">⏳</div>
            </div>
            <a href="{{ route('admin.recipes') }}" class="text-yellow-600 text-sm hover:underline mt-2 inline-block">
                Lihat semua →
            </a>
        </div>

        <!-- Messages -->
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Pesan Baru</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['unread_messages'] }}</p>
                </div>
                <div class="text-4xl">✉️</div>
            </div>
            <a href="{{ route('admin.messages') }}" class="text-blue-600 text-sm hover:underline mt-2 inline-block">
                Lihat semua →
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Recent Pending Recipes -->
        <div class="bg-white rounded-xl shadow-lg">
            <div class="p-6 border-b flex justify-between items-center">
                <h2 class="text-xl font-bold">Resep Menunggu Approval</h2>
                <a href="{{ route('admin.recipes') }}" class="text-orange-600 hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y">
                @forelse($recentPending as $recipe)
                <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                    <div class="flex items-center gap-4">
                        <img src="{{ $recipe->imageUrl() }}" class="w-12 h-12 rounded-lg object-cover">
                        <div>
                            <p class="font-semibold">{{ Str::limit($recipe->title, 30) }}</p>
                            <p class="text-sm text-gray-500">by {{ $recipe->user->name }} • {{ $recipe->category->name }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.recipes') }}" class="text-orange-600 hover:text-orange-700">
                        Review →
                    </a>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500">
                    Tidak ada resep menunggu approval 🎉
                </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-xl shadow-lg">
            <div class="p-6 border-b flex justify-between items-center">
                <h2 class="text-xl font-bold">User Terbaru</h2>
                <a href="{{ route('admin.users') }}" class="text-orange-600 hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y">
                @forelse($recentUsers as $user)
                <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                    <div class="flex items-center gap-4">
                        <img src="{{ $user->avatarUrl() }}" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-semibold">{{ $user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $user->email }} • {{ $user->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs {{ $user->isAdmin() ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                        {{ $user->role->name }}
                    </span>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500">
                    Belum ada user terbaru
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>