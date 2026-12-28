<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold mb-2"
                     style="background-color: #e0eed9; color: #2d531a;">
                    <span>🌶️</span>
                    <span>Dapur Mama Rina • Panel Admin</span>
                </div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    Edit Menu: {{ $menu->nama }}
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Perbarui informasi, harga, foto, atau ketersediaan menu ini.
                </p>
            </div>

            <a href="{{ route('menu.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold border bg-white transition hover:bg-gray-50 self-start sm:self-auto"
               style="border-color: #c2dfb5; color: #2d531a;">
                <span>←</span>
                <span>Kembali ke Daftar Menu</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8" style="background-color: #f7faf5; min-height: calc(100vh - 140px);">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-sm border p-6 sm:p-8" style="border-color: #e0eed9;">

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                        <p class="font-bold mb-1">Periksa kembali data berikut:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nama" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Nama Menu <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $menu->nama) }}" required
                               class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:border-transparent"
                               style="--tw-ring-color: #2d531a;">
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Deskripsi Menu
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="3"
                                  class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:border-transparent"
                                  style="--tw-ring-color: #2d531a;">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="harga" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Harga (Rp) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="harga" name="harga" value="{{ old('harga', $menu->harga) }}" min="0" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:border-transparent"
                                   style="--tw-ring-color: #2d531a;">
                        </div>

                        <div>
                            <label for="is_available" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Status Ketersediaan <span class="text-red-500">*</span>
                            </label>
                            <select id="is_available" name="is_available"
                                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:border-transparent"
                                    style="--tw-ring-color: #2d531a;">
                                <option value="1" {{ old('is_available', $menu->is_available) ? 'selected' : '' }}>✅ Tersedia</option>
                                <option value="0" {{ !old('is_available', $menu->is_available) ? 'selected' : '' }}>🚫 Tidak Tersedia (Habis)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="gambar" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Ganti Foto Menu (Opsional)
                        </label>
                        <input type="file" id="gambar" name="gambar" accept="image/*" onchange="previewFotoMenu(event)"
                               class="w-full rounded-xl border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-700 cursor-pointer">
                        <p class="mt-1 text-xs text-gray-400">Kosongkan jika tidak ingin mengganti foto saat ini.</p>

                        <div id="wadahPreview" class="mt-3 {{ $menu->gambar ? '' : 'hidden' }}">
                            <p class="text-xs font-medium text-gray-500 mb-1.5">Foto saat ini / preview:</p>
                            <img id="imgPreview"
                                 src="{{ $menu->gambar ? asset('storage/' . $menu->gambar) : '' }}"
                                 alt="{{ $menu->nama }}"
                                 class="h-44 w-64 object-cover rounded-2xl border shadow-sm" style="border-color: #c2dfb5;">
                        </div>
                    </div>

                    <div class="pt-4 border-t flex items-center justify-end gap-3" style="border-color: #e0eed9;">
                        <a href="{{ route('menu.index') }}"
                           class="px-5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-sm font-bold text-white shadow-sm transition hover:opacity-90 cursor-pointer"
                                style="background-color: #2d531a;">
                            💾 Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewFotoMenu(event) {
            const file = event.target.files[0];
            if (!file) return;
            const img = document.getElementById('imgPreview');
            const wadah = document.getElementById('wadahPreview');
            img.src = URL.createObjectURL(file);
            wadah.classList.remove('hidden');
        }
    </script>
</x-app-layout>
