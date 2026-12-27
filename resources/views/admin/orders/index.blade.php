<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    Pesanan Masuk
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Pantau pesanan pelanggan Dapur Mama Rina dan perbarui status pesanan.
                </p>
            </div>
            <a href="{{ route('menu.index') }}"
               class="inline-flex items-center px-4 py-2 bg-emerald-700 text-white text-sm font-semibold rounded-lg hover:bg-emerald-800 transition">
                Kelola Menu Warung
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Kartu Ringkasan --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <p class="text-xs font-medium text-gray-500">Menunggu (Pending)</p>
                    <p class="text-3xl font-bold text-amber-600 mt-1">{{ $totalPending }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <p class="text-xs font-medium text-gray-500">Sedang Diproses</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1">{{ $totalDiproses }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <p class="text-xs font-medium text-gray-500">Selesai</p>
                    <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $totalSelesai }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <p class="text-xs font-medium text-gray-500">Total Pesanan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalSemua }}</p>
                </div>
            </div>

            {{-- Filter Status --}}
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
                    <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
                       class="px-4 py-2 rounded-xl text-sm font-medium transition {{ $statusFilter === $key ? 'bg-emerald-700 text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            {{-- Tabel Daftar Pesanan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">Daftar Pesanan Pelanggan</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Halaman ini otomatis memperbarui saat ada pesanan baru masuk.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold">No. Pesanan</th>
                                <th class="px-5 py-3 text-left font-semibold">Pelanggan</th>
                                <th class="px-5 py-3 text-left font-semibold">Menu Dipesan</th>
                                <th class="px-5 py-3 text-left font-semibold">Total & Bayar</th>
                                <th class="px-5 py-3 text-left font-semibold">Status</th>
                                <th class="px-5 py-3 text-right font-semibold">Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($orders as $order)
                                <tr class="hover:bg-gray-50/70">
                                    <td class="px-5 py-4 whitespace-nowrap align-top">
                                        <div class="font-bold text-gray-900">
                                            #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 align-top">
                                        <div class="font-semibold text-gray-900">{{ $order->nama_pelanggan }}</div>
                                    </td>

                                    <td class="px-5 py-4 align-top">
                                        <ul class="space-y-1 text-gray-700">
                                            @foreach ($order->orderItems as $item)
                                                <li>
                                                    <span class="font-medium">{{ $item->menu->nama ?? 'Menu dihapus' }}</span>
                                                    <span class="text-gray-500">× {{ $item->jumlah }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap align-top">
                                        <div class="font-bold text-gray-900">
                                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                        </div>
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded-md text-xs font-semibold uppercase {{ $order->metode_pembayaran === 'qris' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700' }}">
                                            {{ $order->metode_pembayaran }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap align-top">
                                        @php
                                            $badgeClass = match($order->status) {
                                                'pending'    => 'bg-amber-100 text-amber-800',
                                                'diproses'   => 'bg-blue-100 text-blue-800',
                                                'selesai'    => 'bg-emerald-100 text-emerald-800',
                                                'dibatalkan' => 'bg-red-100 text-red-800',
                                                default      => 'bg-gray-100 text-gray-800',
                                            };
                                        @endphp
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $badgeClass }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap text-right align-top">
                                        <div class="flex flex-wrap justify-end gap-1.5">
                                            @if ($order->status === 'pending')
                                                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="diproses">
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition">
                                                        Proses
                                                    </button>
                                                </form>
                                            @endif

                                            @if (in_array($order->status, ['pending', 'diproses']))
                                                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="selesai">
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                                                        Selesai
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST"
                                                      onsubmit="return confirm('Batalkan pesanan #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="dibatalkan">
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-semibold hover:bg-red-100 transition">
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
                                    <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                        Belum ada pesanan untuk kategori ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($orders->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>