<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Hubungi Kami</h1>
            <p class="text-gray-600 text-lg">Punya pertanyaan, saran, atau ingin melaporkan masalah? Kirim pesan ke tim kami!</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

            <!-- Contact Form -->
            <div class="lg:col-span-3 bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-semibold mb-6">Kirim Pesan</h2>

                @if(session()->has('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
                @endif

                <form wire:submit="submit" class="space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                            <input type="text" wire:model="name"
                                class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                                placeholder="Nama Anda">
                            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" wire:model="email"
                                class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                                placeholder="email@example.com">
                            @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subjek</label>
                        <select wire:model="subject" class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                            <option value="">Pilih Subjek</option>
                            <option value="Saran">💡 Saran Fitur</option>
                            <option value="Laporan Bug">🐛 Laporan Bug</option>
                            <option value="Kerjasama">🤝 Kerjasama</option>
                            <option value="Lainnya">📝 Lainnya</option>
                        </select>
                        @error('subject') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                        <textarea wire:model="message" rows="5"
                            class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                            placeholder="Tulis pesan Anda di sini..."></textarea>
                        @error('message') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Rating -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rating Aplikasi (Opsional)</label>
                        <div class="flex gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" wire:click="$set('rating', {{ $i }})"
                                class="text-3xl transition hover:scale-110 focus:outline-none">
                                {{ $i <= $rating ? '⭐' : '☆' }}
                                </button>
                                @endfor
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Beri rating 1-5 bintang</p>
                    </div>

                    <button type="submit" class="w-full bg-orange-600 text-white py-3 rounded-lg hover:bg-orange-700 font-semibold transition flex justify-center items-center gap-2">
                        <span wire:loading.remove wire:target="submit">📤 Kirim Pesan</span>
                        <span wire:loading wire:target="submit">Mengirim...</span>
                    </button>
                </form>
            </div>

            <!-- Sidebar Info -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Quick Contact -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="font-semibold text-lg mb-4">Info Kontak</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="text-2xl">📧</span>
                            <div>
                                <p class="font-medium">Email</p>
                                <p class="text-gray-600 text-sm">support@recipedia.com</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-2xl">📱</span>
                            <div>
                                <p class="font-medium">WhatsApp</p>
                                <p class="text-gray-600 text-sm">+62 812-3456-7890</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-2xl">📍</span>
                            <div>
                                <p class="font-medium">Alamat</p>
                                <p class="text-gray-600 text-sm">Jakarta, Indonesia</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl shadow-lg p-6 text-white">
                    <h3 class="font-semibold text-lg mb-3">Butuh Bantuan Cepat?</h3>
                    <p class="text-white/90 mb-4">Lihat FAQ kami untuk jawaban atas pertanyaan umum.</p>
                    <a href="#" class="inline-block bg-white text-orange-600 px-4 py-2 rounded-lg font-medium hover:bg-gray-100 transition">
                        Lihat FAQ →
                    </a>
                </div>

                <!-- Social Media -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="font-semibold text-lg mb-4">Ikuti Kami</h3>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition">f</a>
                        <a href="#" class="w-10 h-10 bg-pink-600 text-white rounded-full flex items-center justify-center hover:bg-pink-700 transition">📷</a>
                        <a href="#" class="w-10 h-10 bg-sky-500 text-white rounded-full flex items-center justify-center hover:bg-sky-600 transition">🐦</a>
                        <a href="#" class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition">▶️</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>