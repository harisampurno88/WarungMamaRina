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
                    Kelola Menu Warung
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Atur daftar makanan, minuman, harga, dan ketersediaan menu Dapur Mama Rina.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('katalog') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold border bg-white transition hover:bg-gray-50"
                   style="border-color: #c2dfb5; color: #2d531a;">
                    <span>🌐</span>
                    <span>Lihat Beranda</span>
                </a>
                <a href="{{ route('menu.create') }}"
                   class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-sm transition hover:opacity-90"
                   style="background-color: #2d531a;">
                    <span>+</span>
                    <span>Tambah Menu</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8" style="background-color: #f7faf5; min-height: calc(100vh - 140px);">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Notifikasi Sukses / Error --}}
            @if (session('success'))
                <div class="rounded-2xl px-5 py-3.5 text-sm font-medium border flex items-center gap-2.5 shadow-sm"
                     style="background-color: #e0eed9; border-color: #c2dfb5; color: #19300e;">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-2xl bg-red-50 border border-red-200 px-5 py-3.5 text-sm font-medium text-red-700 flex items-center gap-2.5 shadow-sm">
                    <span>⚠️</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @php
                $totalMenu = method_exists($menus, 'total') ? $menus->total() : $menus->count();
                $menuTersedia = $menus->where('is_available', true)->count();
                $menuHabis = $menus->where('is_available', false)->count();
            @endphp

            {{-- Kartu Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl p-5 shadow-sm border flex items-center justify-between"
                     style="border-color: #e0eed9;">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Menu</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalMenu }}</p>
                        <p class="text-xs text-gray-400 mt-1">Semua makanan & minuman</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"
                         style="background-color: #f2f7ef;">
                        🍽️
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm border flex items-center justify-between"
                     style="border-color: #e0eed9;">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Menu Tersedia</p>
                        <p class="text-3xl font-extrabold mt-1" style="color: #2d531a;">{{ $menuTersedia }}</p>
                        <p class="text-xs text-gray-400 mt-1">Tampil di katalog pelanggan</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"
                         style="background-color: #e0eed9;">
                        ✅
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm border flex items-center justify-between"
                     style="border-color: #e0eed9;">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Tidak Tersedia</p>
                        <p class="text-3xl font-extrabold text-red-600 mt-1">{{ $menuHabis }}</p>
                        <p class="text-xs text-gray-400 mt-1">Stok habis / disembunyikan</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center text-2xl">
                        🚫
                    </div>
                </div>
            </div>

            {{-- Kartu Daftar Menu --}}
            <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" style="border-color: #e0eed9;">
                {{-- Toolbar Pencarian & Filter --}}
                <div class="p-5 sm:p-6 border-b flex flex-col md:flex-row md:items-center md:justify-between gap-4"
                     style="border-color: #e0eed9;">
                    <div>
                        <h3 class="font-bold text-lg text-gray-900">Daftar Menu</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Kelola foto, deskripsi, harga, dan status setiap menu.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <div class="relative">
                            <input type="text" id="cariMenuAdmin" placeholder="Cari nama menu..."
                                   class="w-full sm:w-64 rounded-xl border border-gray-200 pl-9 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                                   style="--tw-ring-color: #3f7027;">
                            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
                        </div>
                        <select id="filterStatusAdmin"
                                class="rounded-xl border border-gray-200 px-3.5 py-2 text-sm text-gray-700 bg-white focus:outline-none">
                            <option value="semua">Semua Status</option>
                            <option value="tersedia">Tersedia</option>
                            <option value="habis">Tidak Tersedia</option>
                        </select>
                    </div>
                </div>

                {{-- Tabel Menu --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead style="background-color: #f2f7ef; color: #224013;">
                            <tr class="text-xs uppercase tracking-wider">
                                <th class="px-6 py-3.5 text-left font-bold">Menu</th>
                                <th class="px-6 py-3.5 text-left font-bold">Harga</th>
                                <th class="px-6 py-3.5 text-left font-bold">Status</th>
                                <th class="px-6 py-3.5 text-right font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelBodyMenu" class="divide-y divide-gray-100 bg-white">
                            @forelse ($menus as $menu)
                                <tr class="baris-menu transition hover:bg-gray-50/80"
                                    data-nama="{{ strtolower($menu->nama) }}"
                                    data-status="{{ $menu->is_available ? 'tersedia' : 'habis' }}">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            @if ($menu->gambar)
                                                <img src="{{ asset('storage/' . $menu->gambar) }}"
                                                     alt="{{ $menu->nama }}"
                                                     class="w-16 h-16 rounded-xl object-cover border shrink-0 shadow-sm"
                                                     style="border-color: #e0eed9;">
                                            @else
                                                <div class="w-16 h-16 rounded-xl flex items-center justify-center text-2xl shrink-0 border"
                                                     style="background-color: #f2f7ef; border-color: #e0eed9;">
                                                    🍛
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="font-bold text-gray-900 text-base">
                                                    {{ $menu->nama }}
                                                </div>
                                                <div class="text-xs text-gray-500 mt-0.5 line-clamp-2 max-w-md">
                                                    {{ $menu->deskripsi ?: 'Menu lezat dari Dapur Mama Rina.' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-bold text-base" style="color: #2d531a;">
                                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($menu->is_available)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold"
                                                  style="background-color: #e0eed9; color: #224013;">
                                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #2d531a;"></span>
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                Tidak Tersedia
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a href="{{ route('menu.edit', $menu->id) }}"
                                               class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg text-xs font-semibold border transition hover:opacity-80"
                                               style="background-color: #f2f7ef; border-color: #c2dfb5; color: #2d531a;">
                                                ✏️ Edit
                                            </a>

                                            <form action="{{ route('menu.destroy', $menu->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus menu {{ addslashes($menu->nama) }}?')"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                        Belum ada menu yang tersimpan. Klik <strong>+ Tambah Menu</strong> untuk memulai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($menus, 'hasPages') && $menus->hasPages())
                    <div class="px-6 py-4 border-t" style="border-color: #e0eed9;">
                        {{ $menus->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- Pencarian & Filter Instan di Tabel Admin --}}
    <script>
        (function () {
            const inputCari = document.getElementById('cariMenuAdmin');
            const filterStatus = document.getElementById('filterStatusAdmin');
            const barisMenu = document.querySelectorAll('.baris-menu');

            function saringTabel() {
                const kata = (inputCari?.value || '').toLowerCase().trim();
                const status = filterStatus?.value || 'semua';

                barisMenu.forEach(tr => {
                    const nama = tr.dataset.nama || '';
                    const st = tr.dataset.status || '';
                    const cocokNama = nama.includes(kata);
                    const cocokStatus = status === 'semua' || st === status;
                    tr.style.display = (cocokNama && cocokStatus) ? '' : 'none';
                });
            }

            if (inputCari) inputCari.addEventListener('input', saringTabel);
            if (filterStatus) filterStatus.addEventListener('change', saringTabel);
        })();
    </script>
</x-app-layout>
