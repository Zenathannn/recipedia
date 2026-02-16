<div class="p-6">

    <h1 class="text-3xl font-bold text-gray-900 mb-6">Pesan Kontak</h1>

    @if(session()->has('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4 text-center cursor-pointer {{ $filter === 'all' ? 'ring-2 ring-orange-500' : '' }}" wire:click="$set('filter', 'all')">
            <div class="text-2xl font-bold">{{ $stats['total'] }}</div>
            <div class="text-sm text-gray-600">Total</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center cursor-pointer {{ $filter === 'unread' ? 'ring-2 ring-orange-500' : '' }}" wire:click="$set('filter', 'unread')">
            <div class="text-2xl font-bold text-blue-600">{{ $stats['unread'] }}</div>
            <div class="text-sm text-gray-600">Belum Dibaca</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 text-center cursor-pointer {{ $filter === 'read' ? 'ring-2 ring-orange-500' : '' }}" wire:click="$set('filter', 'read')">
            <div class="text-2xl font-bold text-green-600">{{ $stats['read'] }}</div>
            <div class="text-sm text-gray-600">Sudah Dibaca</div>
        </div>
    </div>

    <!-- Messages List -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        @forelse($messages as $message)
        <div class="p-6 border-b hover:bg-gray-50 cursor-pointer" wire:click="openMessage({{ $message->id }})">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        @if(!$message->is_read)
                        <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                        @endif
                        <h3 class="font-semibold text-lg {{ !$message->is_read ? 'text-gray-900' : 'text-gray-600' }}">
                            {{ $message->subject }}
                        </h3>
                    </div>
                    <p class="text-gray-600 mb-2">{{ Str::limit($message->message, 100) }}</p>
                    <div class="flex items-center gap-4 text-sm text-gray-500">
                        <span>👤 {{ $message->name }}</span>
                        <span>📧 {{ $message->email }}</span>
                        <span>📅 {{ $message->created_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
                <button wire:click.stop="deleteMessage({{ $message->id }})"
                    wire:confirm="Hapus pesan ini?"
                    class="text-red-600 hover:text-red-800 p-2">
                    🗑️
                </button>
            </div>
        </div>
        @empty
        <div class="p-12 text-center text-gray-500">
            Tidak ada pesan
        </div>
        @endforelse

        <div class="p-4 border-t">
            {{ $messages->links() }}
        </div>
    </div>

    <!-- Message Modal -->
    @if($showModal && $selectedMessage)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-xl font-bold">{{ $selectedMessage->subject }}</h3>
                <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700 text-2xl">×</button>
            </div>

            <div class="p-6">
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Dari:</span>
                            <p class="font-medium">{{ $selectedMessage->name }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Email:</span>
                            <p class="font-medium">{{ $selectedMessage->email }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Tanggal:</span>
                            <p class="font-medium">{{ $selectedMessage->created_at->format('d M Y H:i') }}</p>
                        </div>
                        @if($selectedMessage->user)
                        <div>
                            <span class="text-gray-500">User:</span>
                            <p class="font-medium">{{ $selectedMessage->user->name }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="prose max-w-none">
                    <p class="whitespace-pre-wrap">{{ $selectedMessage->message }}</p>
                </div>
            </div>

            <div class="p-6 border-t flex justify-end gap-3">
                <a href="mailto:{{ $selectedMessage->email }}?subject=Re: {{ $selectedMessage->subject }}"
                    class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">
                    📧 Balas via Email
                </a>
                <button wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    @endif
</div>