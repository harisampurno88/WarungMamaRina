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
                    Pesanan Masuk
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Pantau pesanan pelanggan Dapur Mama Rina secara langsung dan perbarui status pesanan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('katalog') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold border bg-white transition hover:bg-gray-50"
                   style="border-color: #c2dfb5; color: #2d531a;">
                    <span>🌐</span>
                    <span>Lihat Beranda</span>
                </a>
                <a href="{{ route('menu.index') }}"
                   class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-sm transition hover:opacity-90"
                   style="background-color: #2d531a;">
                    <span>🍽️</span>
                    <span>Kelola Menu</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8" style="background-color: #f7faf5; min-height: calc(100vh - 140px);">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="rounded-2xl px-5 py-3.5 text-sm font-medium border flex items-center gap-2.5 shadow-sm"
                     style="background-color: #e0eed9; border-color: #c2dfb5; color: #19300e;">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Ringkasan Omzet (Pesanan Selesai) --}}
            <div class="rounded-2xl p-5 sm:p-6 text-white shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                 style="background: linear-gradient(135deg, #224013 0%, #2d531a 60%, #3f7027 100%);">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl shrink-0"
                         style="background-color: rgba(255, 255, 255, 0.16);">
                        💰
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider" style="color: #c2dfb5;">
                            Omzet Hari Ini ({{ now()->format('d M Y') }})
                        </p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white mt-0.5">
                            Rp {{ number_format($omzetHariIni, 0, ',', '.') }}
                        </p>
                        <p class="text-xs mt-1" style="color: #e0eed9;">
                            Dihitung otomatis dari pesanan berstatus <strong>Selesai</strong> hari ini.
                        </p>
                    </div>
                </div>

                <div class="sm:text-right border-t sm:border-t-0 sm:border-l pt-3 sm:pt-0 sm:pl-6"
                     style="border-color: rgba(255, 255, 255, 0.2);">
                    <p class="text-xs font-medium" style="color: #c2dfb5;">Total Seluruh Omzet Selesai</p>
                    <p class="text-lg sm:text-xl font-bold text-white mt-0.5">
                        Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Kartu Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-5 shadow-sm border flex items-center justify-between"
                     style="border-color: #e0eed9;">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Menunggu (Pending)</p>
                        <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $totalPending }}</p>
                        <p class="text-xs text-gray-400 mt-1">Perlu segera dikonfirmasi</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-2xl">
                        ⏳
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm border flex items-center justify-between"
                     style="border-color: #e0eed9;">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Sedang Diproses</p>
                        <p class="text-3xl font-extrabold text-blue-600 mt-1">{{ $totalDiproses }}</p>
                        <p class="text-xs text-gray-400 mt-1">Sedang dimasak di dapur</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-2xl">
                        🔥
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm border flex items-center justify-between"
                     style="border-color: #e0eed9;">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Selesai</p>
                        <p class="text-3xl font-extrabold mt-1" style="color: #2d531a;">{{ $totalSelesai }}</p>
                        <p class="text-xs text-gray-400 mt-1">Pesanan sudah diserahkan</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"
                         style="background-color: #e0eed9;">
                        ✅
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm border flex items-center justify-between"
                     style="border-color: #e0eed9;">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Pesanan</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalSemua }}</p>
                        <p class="text-xs text-gray-400 mt-1">Semua riwayat transaksi</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl"
                         style="background-color: #f2f7ef;">
                        🧾
                    </div>
                </div>
            </div>

            {{-- Kartu Tabel Pesanan --}}
            <div class="bg-white rounded-2xl shadow-sm border overflow-hidden" style="border-color: #e0eed9;">
                {{-- Header Tabel + Filter Status + Pencarian --}}
                <div class="p-5 sm:p-6 border-b space-y-4" style="border-color: #e0eed9;">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h3 class="font-bold text-lg text-gray-900">Daftar Pesanan Pelanggan</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Halaman ini otomatis memperbarui saat ada pesanan baru masuk.</p>
                        </div>

                        <div class="relative">
                            <input type="text" id="cariPesananAdmin" placeholder="Cari nama atau no. pesanan..."
                                   class="w-full sm:w-64 rounded-xl border border-gray-200 pl-9 pr-4 py-2 text-sm focus:outline-none">
                            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
                        </div>
                    </div>

                    {{-- Tab Filter Status --}}
                    <div class="flex flex-wrap gap-2">
                        @php
                            $tabs = [
                                'semua' => 'Semua',
                                'pending' => 'Pending',
                                'diproses' => 'Diproses',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                            ];
                        @endphp
                        @foreach ($tabs as $key => $label)
                            @if ($statusFilter === $key)
                                <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
                                   class="px-4 py-1.5 rounded-xl text-xs sm:text-sm font-semibold text-white shadow-sm transition"
                                   style="background-color: #2d531a;">
                                    {{ $label }}
                                </a>
                            @else
                                <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
                                   class="px-4 py-1.5 rounded-xl text-xs sm:text-sm font-medium bg-white text-gray-600 border transition hover:bg-gray-50"
                                   style="border-color: #e0eed9;">
                                    {{ $label }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead style="background-color: #f2f7ef; color: #224013;">
                            <tr class="text-xs uppercase tracking-wider">
                                <th class="px-6 py-3.5 text-left font-bold">No. Pesanan</th>
                                <th class="px-6 py-3.5 text-left font-bold">Pelanggan</th>
                                <th class="px-6 py-3.5 text-left font-bold">Menu Dipesan</th>
                                <th class="px-6 py-3.5 text-left font-bold">Total & Bayar</th>
                                <th class="px-6 py-3.5 text-left font-bold">Status</th>
                                <th class="px-6 py-3.5 text-right font-bold">Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($orders as $order)
                                @php
                                    $nomorPesanan = str_pad($order->id, 5, '0', STR_PAD_LEFT);
                                @endphp
                                <tr class="baris-pesanan transition hover:bg-gray-50/80"
                                    data-cari="{{ strtolower($order->nama_pelanggan . ' ' . $nomorPesanan) }}">
                                    <td class="px-6 py-4 whitespace-nowrap align-top">
                                        <div class="font-bold text-gray-900">
                                            #{{ $nomorPesanan }}
                                        </div>
                                        <div class="text-xs text-gray-400 mt-0.5">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 align-top">
                                        <div class="font-bold text-gray-900">{{ $order->nama_pelanggan }}</div>
                                    </td>

                                    <td class="px-6 py-4 align-top">
                                        <ul class="space-y-1 text-gray-700">
                                            @foreach ($order->orderItems as $item)
                                                <li class="flex items-center gap-1.5">
                                                    <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: #3f7027;"></span>
                                                    <span class="font-medium">{{ $item->menu->nama ?? 'Menu dihapus' }}</span>
                                                    <span class="text-xs font-semibold px-1.5 py-0.5 rounded bg-gray-100 text-gray-600">
                                                        × {{ $item->jumlah }}
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap align-top">
                                        <div class="font-bold text-base" style="color: #2d531a;">
                                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                        </div>
                                        <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase {{ $order->metode_pembayaran === 'qris' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-gray-100 text-gray-700' }}">
                                            {{ $order->metode_pembayaran }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap align-top">
                                        @if ($order->status === 'pending')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Pending
                                            </span>
                                        @elseif ($order->status === 'diproses')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                Diproses
                                            </span>
                                        @elseif ($order->status === 'selesai')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold"
                                                  style="background-color: #e0eed9; color: #224013;">
                                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: #2d531a;"></span>
                                                Selesai
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                Dibatalkan
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right align-top">
                                        <div class="flex flex-wrap justify-end gap-1.5">
                                            @if ($order->status === 'pending')
                                                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="diproses">
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition shadow-sm">
                                                        🔥 Proses
                                                    </button>
                                                </form>
                                            @endif

                                            @if (in_array($order->status, ['pending', 'diproses']))
                                                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="selesai">
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg text-white text-xs font-semibold transition shadow-sm hover:opacity-90"
                                                        style="background-color: #2d531a;">
                                                        ✅ Selesai
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST"
                                                      onsubmit="return confirm('Batalkan pesanan #{{ $nomorPesanan }}?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="dibatalkan">
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold hover:bg-red-100 transition">
                                                        Batal
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400 italic">Selesai diproses</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                        Belum ada pesanan untuk kategori ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($orders->hasPages())
                <div class="px-6 py-4 border-t flex flex-col sm:flex-row items-center justify-between gap-4 bg-white"
                    style="border-color: #e0eed9;">
                    <p class="text-xs sm:text-sm text-gray-500">
                        Menampilkan
                        <span class="font-bold text-gray-800">{{ $orders->firstItem() ?? 0 }} - {{ $orders->lastItem() ?? 0 }}</span>
                        dari
                        <span class="font-bold text-gray-800">{{ $orders->total() }}</span>
                        pesanan
                    </p>

                    <div class="flex flex-wrap items-center justify-center gap-1.5">
                        {{-- Tombol Sebelumnya --}}
                        @if ($orders->onFirstPage())
                            <span class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl border border-gray-200 bg-gray-50 text-xs sm:text-sm font-medium text-gray-400 cursor-not-allowed">
                                <span>←</span>
                                <span>Sebelumnya</span>
                            </span>
                        @else
                            <a href="{{ $orders->previousPageUrl() }}"
                            class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl border border-gray-200 bg-white text-xs sm:text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                <span>←</span>
                                <span>Sebelumnya</span>
                            </a>
                        @endif

                        {{-- Nomor Halaman --}}
                        @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                            @if ($page == $orders->currentPage())
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-xs sm:text-sm font-bold text-white shadow-sm"
                                    style="background-color: #2d531a;">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                class="inline-flex items-center justify-center w-9 h-9 rounded-xl border border-gray-200 bg-white text-xs sm:text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Tombol Selanjutnya --}}
                        @if ($orders->hasMorePages())
                            <a href="{{ $orders->nextPageUrl() }}"
                            class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl border border-gray-200 bg-white text-xs sm:text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                <span>Selanjutnya</span>
                                <span>→</span>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl border border-gray-200 bg-gray-50 text-xs sm:text-sm font-medium text-gray-400 cursor-not-allowed">
                                <span>Selanjutnya</span>
                                <span>→</span>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            </div>

        </div>
    </div>

    <script>
        (function () {
            const inputCari = document.getElementById('cariPesananAdmin');
            const baris = document.querySelectorAll('.baris-pesanan');

            if (inputCari) {
                inputCari.addEventListener('input', () => {
                    const kata = inputCari.value.toLowerCase().trim();
                    baris.forEach(tr => {
                        const teks = tr.dataset.cari || '';
                        tr.style.display = teks.includes(kata) ? '' : 'none';
                    });
                });
            }
        })();
    </script>
</x-app-layout>
