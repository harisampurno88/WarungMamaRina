<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <title>Detail Pesanan #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }} — Dapur Mama Rina</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f2f7ef',
                            100: '#e0eed9',
                            200: '#c2dfb5',
                            500: '#3f7027',
                            600: '#2d531a',
                            700: '#224013',
                            800: '#19300e',
                            900: '#12230a',
                        }
                    }
                }
            }
        }
    </script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
            }
            .print-card {
                border: 1px solid #e5e7eb !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-stone-50 text-stone-900 antialiased flex flex-col justify-between">

    {{-- Header / Navbar Konsisten dengan Tema Utama --}}
    <header class="no-print sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex h-16 sm:h-20 max-w-4xl items-center justify-between px-4 sm:px-6">

            <a href="{{ route('katalog') }}" class="flex items-center gap-2 sm:gap-3 shrink min-w-0">
                <img
                    src="{{ asset('storage/menus/logo-dapur-mama-rina.jpeg') }}"
                    alt="Logo Dapur Mama Rina"
                    class="h-9 sm:h-12 w-auto object-contain shrink-0"
                >
                <div class="min-w-0 flex flex-col justify-center">
                    <span class="text-sm sm:text-lg font-extrabold text-brand-800 leading-tight whitespace-nowrap">
                        Dapur Mama Rina
                    </span>
                    <span class="hidden sm:block text-[11px] font-semibold text-brand-600 whitespace-nowrap">
                        Spesial Ayam Geprek Sambel Ijo
                    </span>
                </div>
            </a>

            <a href="{{ route('katalog') }}"
               class="inline-flex items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-3 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-bold text-stone-700 shadow-sm transition hover:bg-brand-50 hover:text-brand-700 active:scale-95">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali</span>
            </a>

        </div>
    </header>

    {{-- Konten Utama Struk Pesanan --}}
    <main class="mx-auto w-full max-w-4xl px-4 py-8 sm:py-12 flex-1">

        @if (session('success'))
            <div class="no-print mb-6 rounded-2xl border border-brand-200 bg-brand-50 p-4 text-xs sm:text-sm text-brand-900 flex items-center gap-3">
                <span class="text-xl">✅</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Judul Halaman & Notifikasi Status --}}
        <div class="mb-6 sm:mb-8 text-center sm:text-left flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-brand-100 px-3 py-1 text-xs font-bold text-brand-800">
                    <span class="h-2 w-2 rounded-full bg-brand-600 animate-pulse"></span>
                    Pesanan Berhasil Dicatat
                </span>
                <h1 class="mt-2 text-2xl sm:text-4xl font-extrabold text-stone-900">
                    Detail Pesanan
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-stone-500">
                    Simpan nomor pesanan ini sebagai bukti saat konfirmasi ke Dapur Mama Rina.
                </p>
            </div>

            {{-- Tombol Cetak Nota --}}
            <button
                type="button"
                onclick="window.print()"
                class="no-print self-center sm:self-auto inline-flex items-center gap-2 rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-xs sm:text-sm font-semibold text-stone-700 shadow-sm transition hover:bg-stone-50 active:scale-95"
            >
                <svg class="h-4 w-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak / Simpan Nota</span>
            </button>
        </div>

        {{-- Kartu Utama Struk Digital (Digital Invoice Card) --}}
        <div class="print-card rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-sm">

            {{-- Header Struk: Nomor Pesanan & Status --}}
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-stone-200 pb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Nomor Pesanan</span>
                    <p class="mt-1 text-2xl sm:text-3xl font-black text-brand-800">
                        #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                    </p>
                    <p class="mt-1 text-xs text-stone-500 flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $order->created_at->format('d/m/Y • H:i') }} WIB</span>
                    </p>
                </div>

                @php
                    $statusStyle = match($order->status) {
                        'diproses'   => 'background-color: #dbeafe; color: #1e40af; border-color: #bfdbfe;',
                        'selesai'    => 'background-color: #e0eed9; color: #224013; border-color: #c2dfb5;',
                        'dibatalkan' => 'background-color: #fee2e2; color: #991b1b; border-color: #fecaca;',
                        default      => 'background-color: #fef3c7; color: #92400e; border-color: #fde68a;',
                    };

                    $dotColor = match($order->status) {
                        'diproses'   => '#2563eb',
                        'selesai'    => '#2d531a',
                        'dibatalkan' => '#dc2626',
                        default      => '#d97706',
                    };

                    $subStatus = match($order->status) {
                        'diproses'   => 'Sedang Dimasak di Dapur 🔥',
                        'selesai'    => 'Pesanan Selesai & Siap Diambil ✅',
                        'dibatalkan' => 'Pesanan Dibatalkan ❌',
                        default      => 'Menunggu Konfirmasi / Pembayaran',
                    };
                @endphp

                <div class="text-left sm:text-right">
                    <span class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1 text-xs font-bold capitalize"
                        style="{{ $statusStyle }}">
                        <span class="h-2 w-2 rounded-full" style="background-color: {{ $dotColor }};"></span>
                        Status: {{ $order->status }}
                    </span>
                    <p class="mt-1 text-xs font-medium text-stone-500">
                        {{ $subStatus }}
                    </p>
                </div>

            </div>

            {{-- Informasi Pemesan & Pembayaran --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-b border-stone-200 py-5">
                <div class="rounded-2xl bg-stone-50 p-4 border border-stone-100">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Nama Pelanggan</span>
                    <p class="mt-1 text-base font-extrabold text-stone-900 capitalize flex items-center gap-2">
                        <span>👤</span> {{ $order->nama_pelanggan }}
                    </p>
                </div>

                <div class="rounded-2xl bg-stone-50 p-4 border border-stone-100">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Metode Pembayaran</span>
                    <p class="mt-1 text-base font-extrabold text-stone-900 flex items-center gap-2">
                        @if ($order->metode_pembayaran === 'qris')
                            <span>📱</span> QRIS Instan
                        @else
                            <span>💵</span> Bayar Tunai (Cash di Tempat)
                        @endif
                    </p>
                </div>
            </div>

            {{-- Rincian Menu Yang Dipesan --}}
            <div class="pt-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base sm:text-lg font-extrabold text-stone-900">
                        Menu yang Dipesan
                    </h2>
                    <span class="text-xs font-semibold text-brand-700 bg-brand-50 px-2.5 py-1 rounded-lg">
                        {{ $order->orderItems->count() }} Menu
                    </span>
                </div>

                <div class="space-y-3">
                    @foreach ($order->orderItems as $item)
                        <div class="flex items-center justify-between gap-3 rounded-2xl bg-stone-50/70 p-3.5 border border-stone-100 transition hover:bg-stone-50">
                            <div class="flex items-center gap-3 min-w-0">
                                {{-- Foto Menu / Ikon --}}
                                <div class="flex h-12 w-12 sm:h-14 sm:w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-stone-200">
                                    @if ($item->menu && $item->menu->gambar)
                                        <img src="{{ asset('storage/' . $item->menu->gambar) }}" alt="{{ $item->menu->nama }}" class="h-full w-full object-cover">
                                    @else
                                        <span class="text-xl">🍱</span>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <h3 class="truncate text-xs sm:text-sm font-bold text-stone-900">
                                        {{ $item->menu?->nama ?? 'Menu sudah tidak tersedia' }}
                                    </h3>
                                    <p class="mt-0.5 text-xs text-stone-500">
                                        <span class="font-semibold text-brand-700">{{ $item->jumlah }} porsi</span> × Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <p class="shrink-0 text-xs sm:text-sm font-black text-stone-900">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Ringkasan Total Pembayaran --}}
            <div class="mt-6 border-t-2 border-dashed border-stone-200 pt-5">
                <div class="flex items-center justify-between text-xs sm:text-sm text-stone-500 mb-2">
                    <span>Subtotal Menu</span>
                    <span class="font-bold text-stone-800">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-xs sm:text-sm text-stone-500 mb-4">
                    <span>Biaya Layanan & Pemesanan</span>
                    <span class="font-bold text-brand-600">Gratis (Rp 0)</span>
                </div>

                <div class="flex items-center justify-between border-t border-stone-200 pt-4">
                    <div>
                        <span class="text-xs sm:text-sm font-bold text-stone-600 uppercase tracking-wider">Total Pembayaran</span>
                        <p class="text-[11px] text-stone-400">Sudah termasuk semua menu yang dipilih</p>
                    </div>
                    <span class="text-2xl sm:text-3xl font-black text-brand-600">
                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>

        </div>

        {{-- Kartu Petunjuk Pembayaran --}}
        <div class="print-card mt-6 rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 text-center shadow-sm">
            <h2 class="text-lg sm:text-xl font-extrabold text-stone-900">
                Instruksi Pembayaran
            </h2>

            @if ($order->metode_pembayaran === 'qris')
                <h3 class="text-lg sm:text-xl font-bold text-stone-900">Instruksi Pembayaran</h3>
                <p class="mt-2 text-sm text-stone-500 max-w-md mx-auto">
                    Pindai kode QRIS di bawah ini melalui aplikasi GoPay, OVO, Dana, BCA, atau mobile banking Anda.
                </p>

                <div class="my-6 flex flex-col items-center justify-center gap-3">
                    <div class="w-60 sm:w-64 rounded-2xl border-2 border-brand-200 bg-white p-3 shadow-sm">
                        <img src="{{ asset('images/qris.jpeg') }}"
                            alt="QRIS Pembayaran Dapur Mama Rina"
                            class="w-full h-auto rounded-xl object-contain">
                    </div>

                    <a href="{{ asset('images/qris.jpeg') }}" download="QRIS-Dapur-Mama-Rina.png"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 hover:text-brand-800 hover:underline print:hidden">
                        ⬇️ Unduh Gambar QRIS
                    </a>
                </div>

{{-- Biarkan blok Nominal Bayar & teks "Pastikan nama penerima..." tetap di bawah sini --}}


                <div class="mt-4 inline-block rounded-xl bg-brand-100 px-3.5 py-1.5 text-xs font-bold text-brand-800">
                    Nominal Bayar: Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                </div>
                <p class="mt-2 text-xs text-stone-500">
                    Pastikan nama penerima sesuai sebelum menyelesaikan pembayaran.
                </p>
            @else
                <div class="mx-auto mt-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-100 text-2xl shadow-inner">
                    💵
                </div>

                <h3 class="mt-3 text-base font-bold text-stone-900">Pembayaran Tunai di Kasir / Tempat</h3>
                <p class="mt-1 text-xs sm:text-sm text-stone-500 max-w-md mx-auto leading-relaxed">
                    Silakan sebutkan nomor pesanan <strong>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong> dan bayarkan sejumlah uang pas sebesar <strong class="text-brand-700">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong> kepada petugas Dapur Mama Rina.
                </p>
            @endif

            <div class="mt-5 rounded-2xl bg-amber-50/80 border border-amber-200 p-4 text-left text-xs text-amber-900 leading-relaxed flex items-start gap-3">
                <span class="text-base shrink-0">⏳</span>
                <div>
                    <strong>Status: Menunggu Konfirmasi ({{ ucfirst($order->status) }}).</strong>
                    Pesanan Anda telah masuk ke sistem dan akan mulai dimasak oleh dapur setelah pembayaran dikonfirmasi.
                </div>
            </div>
        </div>

        @if (in_array($order->status, ['pending', 'diproses']))
        <div id="kotakPushNotif"
            class="my-5 rounded-2xl border p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white shadow-sm print:hidden"
            style="border-color: #c2dfb5; background-color: #f2f7ef;">
            <div>
                <p class="font-bold text-sm" style="color: #19300e;">
                    🔔 Mau dapat notifikasi meski keluar dari web?
                </p>
                <p id="teksStatusPush" class="text-xs text-stone-600 mt-0.5">
                    Aktifkan notifikasi agar kami bisa mengabari saat makanan sedang dimasak atau sudah selesai.
                </p>
            </div>
            <button type="button" id="btnAktifkanPush" onclick="aktifkanWebPush()"
                    class="shrink-0 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white shadow-sm transition hover:opacity-90"
                    style="background-color: #2d531a;">
                Aktifkan Notifikasi
            </button>
        </div>
    @endif


        {{-- Tombol Aksi Bawah --}}
        <div class="no-print mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('katalog') }}"
               class="w-full sm:w-auto text-center rounded-2xl bg-brand-600 px-8 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-600/20 transition hover:bg-brand-700 active:scale-95">
                ← Kembali ke Katalog Menu
            </a>

            <a href="https://wa.me/?text=Halo%20Dapur%20Mama%20Rina,%20saya%20sudah%20membuat%20pesanan%20nomor%20%23{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}%20atas%20nama%20{{ urlencode($order->nama_pelanggan) }}."
               target="_blank"
               rel="noopener noreferrer"
               class="w-full sm:w-auto text-center rounded-2xl border border-stone-300 bg-white px-6 py-3.5 text-sm font-bold text-stone-700 shadow-sm transition hover:bg-stone-50 active:scale-95 flex items-center justify-center gap-2">
                <span>💬</span>
                <span>Konfirmasi via WhatsApp</span>
            </a>
        </div>

    </main>

    {{-- Footer Konsisten --}}
    <footer class="no-print border-t border-stone-200 bg-stone-50 py-6 text-center text-xs text-stone-500">
        <p class="font-bold text-brand-800">Dapur Mama Rina — Spesial Ayam Geprek Sambel Ijo</p>
        <p class="mt-1">&copy; {{ date('Y') }} Dapur Mama Rina. Hak cipta dilindungi.</p>
    </footer>

   {{-- Modal / Pop-up Notifikasi Perubahan Status untuk Pelanggan --}}
    <div id="modalNotifPelanggan"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full p-6 text-center border-2"
            style="border-color: #c2dfb5;">
            <div id="ikonNotifPelanggan"
                class="mx-auto w-16 h-16 rounded-full flex items-center justify-center text-3xl mb-4"
                style="background-color: #e0eed9;">
                🔔
            </div>
            <h3 id="judulNotifPelanggan" class="text-xl font-extrabold text-stone-900">
                Status Pesanan Diperbarui
            </h3>
            <p id="pesanNotifPelanggan" class="text-sm text-stone-600 mt-2 leading-relaxed"></p>
            <button type="button"
                    onclick="document.getElementById('modalNotifPelanggan').classList.add('hidden')"
                    class="mt-6 w-full py-2.5 px-4 rounded-xl text-white font-bold text-sm shadow-sm transition hover:opacity-90"
                    style="background-color: #2d531a;">
                Oke, Mengerti
            </button>
        </div>
    </div>

    <script>
    (function () {
        const orderId = "{{ $order->id }}";
        const statusSekarang = "{{ $order->status }}";
        const kunciNotif = "dmr_notif_order_" + orderId;

        function bunyiNotifPelanggan() {
            try {
                const Ctx = window.AudioContext || window.webkitAudioContext;
                if (!Ctx) return;
                const ctx = new Ctx();
                [587.33, 880, 1174.66].forEach((freq, i) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime + i * 0.12);
                    gain.gain.setValueAtTime(0.001, ctx.currentTime + i * 0.12);
                    gain.gain.exponentialRampToValueAtTime(0.15, ctx.currentTime + i * 0.12 + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + i * 0.12 + 0.25);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + i * 0.12);
                    osc.stop(ctx.currentTime + i * 0.12 + 0.28);
                });
            } catch (e) {}
        }

        function tampilkanNotifStatus(statusBaru) {
            const modal = document.getElementById('modalNotifPelanggan');
            const ikon = document.getElementById('ikonNotifPelanggan');
            const judul = document.getElementById('judulNotifPelanggan');
            const pesan = document.getElementById('pesanNotifPelanggan');
            if (!modal) return;

            if (statusBaru === 'diproses') {
                ikon.textContent = '🔥';
                ikon.style.backgroundColor = '#dbeafe';
                judul.textContent = 'Pesanan Sedang Dimasak!';
                pesan.textContent = 'Kabar baik! Pesanan Anda sedang diproses oleh Dapur Mama Rina. Mohon ditunggu sebentar ya.';
            } else if (statusBaru === 'selesai') {
                ikon.textContent = '✅';
                ikon.style.backgroundColor = '#e0eed9';
                judul.textContent = 'Pesanan Anda Sudah Selesai!';
                pesan.textContent = 'Yeay! Makanan Anda sudah siap diambil atau disajikan. Selamat menikmati hidangan Dapur Mama Rina!';
            } else if (statusBaru === 'dibatalkan') {
                ikon.textContent = '❌';
                ikon.style.backgroundColor = '#fee2e2';
                judul.textContent = 'Pesanan Dibatalkan';
                pesan.textContent = 'Mohon maaf, pesanan Anda dibatalkan oleh pihak warung. Silakan hubungi petugas untuk informasi lebih lanjut.';
            } else {
                return;
            }

            modal.classList.remove('hidden');
            bunyiNotifPelanggan();
        }

        // 1. Jika halaman baru saja reload karena ada perubahan status, langsung munculkan pop-up notifikasinya
        const statusPendingNotif = sessionStorage.getItem(kunciNotif);
        if (statusPendingNotif) {
            sessionStorage.removeItem(kunciNotif);
            tampilkanNotifStatus(statusPendingNotif);
        }

        // 2. Pantau terus perubahan status setiap 4 detik selama pesanan belum selesai/dibatalkan
        if (statusSekarang === 'pending' || statusSekarang === 'diproses') {
            setInterval(async () => {
                try {
                    const res = await fetch("{{ route('order.status', $order->id) }}");
                    if (!res.ok) return;
                    const data = await res.json();

                    if (data.status && data.status !== statusSekarang) {
                        sessionStorage.setItem(kunciNotif, data.status);
                        window.location.reload();
                    }
                } catch (e) {}
            }, 4000);
        }
    })();
    </script>

    <script>
    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);
        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    async function aktifkanWebPush() {
        const btn = document.getElementById('btnAktifkanPush');
        const teks = document.getElementById('teksStatusPush');
        const vapidPublicKey = "{{ config('services.webpush.public_key') }}";

        if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
            alert('Browser Anda belum mendukung Push Notification.');
            return;
        }

        if (!vapidPublicKey) {
            alert('VAPID_PUBLIC_KEY belum diatur di file .env.');
            return;
        }

        try {
            btn.disabled = true;
            btn.textContent = 'Mengaktifkan...';

            const izin = await Notification.requestPermission();
            if (izin !== 'granted') {
                btn.disabled = false;
                btn.textContent = 'Aktifkan Notifikasi';
                alert('Izin notifikasi ditolak. Silakan izinkan notifikasi di pengaturan browser.');
                return;
            }

            const reg = await navigator.serviceWorker.register('/sw.js');
            await navigator.serviceWorker.ready;

            const subscription = await reg.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(vapidPublicKey)
            });

            const key = subscription.getKey('p256dh');
            const token = subscription.getKey('auth');
            const toBase64 = (buf) => btoa(String.fromCharCode.apply(null, new Uint8Array(buf)));

            const res = await fetch("{{ route('order.subscribePush', $order->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    endpoint: subscription.endpoint,
                    public_key: toBase64(key),
                    auth_token: toBase64(token)
                })
            });

            if (res.ok) {
                btn.textContent = '✅ Notifikasi Aktif';
                btn.style.backgroundColor = '#3f7027';
                teks.textContent = 'Notifikasi aktif! Anda boleh menutup halaman ini—notifikasi akan tetap masuk saat pesanan selesai.';
            } else {
                throw new Error('Gagal menyimpan langganan.');
            }
        } catch (err) {
            console.error(err);
            btn.disabled = false;
            btn.textContent = 'Coba Lagi';
            alert('Gagal mengaktifkan notifikasi: ' + err.message);
        }
    }
    </script>

</body>
</html>