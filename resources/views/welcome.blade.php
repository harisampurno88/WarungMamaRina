<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <title>Dapur Mama Rina - Spesial Ayam Geprek Sambel Ijo</title>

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
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-toast {
            animation: slideUpFade 0.25s ease-out forwards;
        }
        html, body {
            max-width: 100vw;
            overflow-x: hidden;
        }
    </style>
</head>

<body class="min-h-screen bg-stone-50 text-stone-900 antialiased overflow-x-hidden">

    {{-- Navbar Responsif Anti-Terpotong --}}
    <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex h-16 sm:h-20 max-w-7xl items-center justify-between px-3 sm:px-6 lg:px-8">

            {{-- Logo & Nama Brand (Terkunci 1 Baris pada Layar HP) --}}
            <a href="{{ route('katalog') }}" class="flex items-center gap-2 sm:gap-3 shrink min-w-0">
                <img
                    src="{{ asset('storage/menus/logo-dapur-mama-rina.jpeg') }}"
                    alt="Logo Dapur Mama Rina"
                    class="h-9 sm:h-12 md:h-14 w-auto object-contain shrink-0"
                >

                <div class="min-w-0 flex flex-col justify-center">
                    <div class="flex items-center gap-1.5">
                        <span class="text-sm sm:text-lg md:text-xl font-extrabold text-brand-800 leading-tight whitespace-nowrap">
                            Dapur Mama Rina
                        </span>
                        <span class="hidden rounded-full border border-amber-300 bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800 lg:inline-block">
                            Since 2023
                        </span>
                    </div>
                    <span class="hidden sm:block text-[11px] md:text-xs font-semibold text-brand-600 whitespace-nowrap">
                        Spesial Ayam Geprek Sambel Ijo
                    </span>
                </div>
            </a>

            {{-- Navigasi Menu Desktop --}}
            <nav class="hidden items-center gap-6 text-sm font-semibold text-stone-600 md:flex">
                <a href="#beranda" class="transition hover:text-brand-600">Beranda</a>
                <a href="#menu" class="transition hover:text-brand-600">Daftar Menu</a>
                <a href="#cara-pesan" class="transition hover:text-brand-600">Cara Pesan</a>
                <a href="#lokasi" class="transition hover:text-brand-600">Lokasi</a>
            </nav>

            {{-- Tombol Aksi Kanan (Ringkas & Pas di HP) --}}
            <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                <button type="button" id="btnToggleSuara" onclick="toggleSuara()" title="Aktifkan/Matikan Suara"
                    class="inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-xl border border-stone-200 bg-white text-brand-700 hover:bg-brand-50 transition-colors shrink-0"
                    aria-label="Toggle suara">
                    <span id="ikonSuara" class="text-base leading-none">🔊</span>
                </button>

                {{-- Tombol Buka Keranjang Pesanan --}}
                <button
                    type="button"
                    onclick="bukaKeranjang()"
                    class="relative inline-flex items-center gap-1.5 rounded-xl bg-brand-600 px-2.5 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-bold text-white shadow-md transition hover:bg-brand-700 active:scale-95"
                    title="Lihat Keranjang Pesanan"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="hidden sm:inline">Pesanan</span>
                    <span id="navCartCount" class="rounded-full bg-white px-1.5 py-0.2 text-[10px] sm:text-xs font-black text-brand-700">0</span>
                </button>

                @auth
                    <a href="{{ route('menu.index') }}"
                       class="rounded-xl border border-brand-200 bg-brand-50 px-2.5 py-1.5 sm:px-3.5 sm:py-2 text-xs sm:text-sm font-semibold text-brand-700 transition hover:bg-brand-100 whitespace-nowrap">
                        <span class="sm:hidden">Kelola</span>
                        <span class="hidden sm:inline">Kelola Menu</span>
                    </a>
                @endauth
            </div>

        </div>
    </header>

    {{-- Notifikasi Sukses / Error --}}
    <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mt-4 sm:mt-5 rounded-xl border border-brand-200 bg-brand-50 p-3.5 sm:p-4 text-xs sm:text-sm text-brand-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-4 sm:mt-5 rounded-xl border border-red-200 bg-red-50 p-3.5 sm:p-4 text-xs sm:text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 sm:mt-5 rounded-xl border border-red-200 bg-red-50 p-3.5 sm:p-4 text-xs sm:text-sm text-red-800">
                <p class="font-semibold">Terjadi kesalahan:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Hero Section Responsif --}}
    <section id="beranda" class="bg-gradient-to-b from-brand-50/90 via-white to-stone-50 py-8 sm:py-14">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 sm:gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">

            <div class="space-y-4 sm:space-y-5 lg:col-span-7">
                <span class="inline-block max-w-full rounded-full border border-brand-200 bg-brand-100 px-3 py-1 text-[11px] sm:text-xs font-bold text-brand-800 leading-tight">
                    🌶️ Spesial Ayam Geprek Sambel Ijo • Fresh Setiap Hari
                </span>

                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold leading-tight text-stone-900">
                    Pedas Gurihnya Bikin Nagih!
                    <span class="text-brand-600 block sm:inline">Dapur Mama Rina</span>
                    Siap Menemani!
                </h1>

                <p class="text-sm sm:text-lg text-stone-600 leading-relaxed">
                    Nikmati renyahnya Ayam Geprek crispy berpadu dengan Sambel Ijo ulek segar khas Dapur Mama Rina, harga bersahabat, dan kualitas terbaik.
                </p>

                <div class="flex flex-col sm:flex-row gap-2.5 sm:gap-3 pt-2">
                    <a href="#menu"
                       class="w-full sm:w-auto text-center rounded-xl bg-brand-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-600/20 transition hover:bg-brand-700 active:scale-95">
                        Lihat Menu Makanan
                    </a>

                    <a href="#cara-pesan"
                       class="w-full sm:w-auto text-center rounded-xl border border-stone-300 bg-white px-6 py-3.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-100 active:scale-95">
                        Cara Pemesanan
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                {{-- Carousel 3 Gambar Menu Dapur Mama Rina --}}
                <div class="relative h-60 sm:h-72 md:h-80 w-full overflow-hidden rounded-2xl sm:rounded-3xl border-2 sm:border-4 border-white shadow-xl sm:shadow-2xl bg-stone-900 group">
                    {{-- Slide 1 --}}
                    <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100">
                        <img
                            src="{{ asset('storage/menus/hero-warung.jpeg') }}"
                            alt="Paket Nasi Ayam Geprek Sambel Ijo"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-950/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 sm:bottom-4 sm:left-4 sm:right-4 flex items-center justify-between rounded-xl sm:rounded-2xl bg-white/95 px-3 py-2 sm:px-4 sm:py-3 shadow-lg backdrop-blur">
                            <div class="min-w-0 pr-2">
                                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-brand-700">Menu Utama #1</span>
                                <p class="truncate text-xs sm:text-sm font-bold text-stone-900">Paket Ayam Geprek Sambel Ijo</p>
                            </div>
                            <span class="shrink-0 rounded-lg sm:rounded-xl bg-brand-600 px-2.5 py-1 sm:px-3 sm:py-1.5 text-[10px] sm:text-xs font-bold text-white shadow">Spesial</span>
                        </div>
                    </div>

                    {{-- Slide 2 --}}
                    <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 pointer-events-none">
                        <img
                            src="{{ asset('storage/menus/tempe-goreng-tepung.jpeg') }}"
                            alt="Tempe Goreng Tepung Crispy"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-950/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 sm:bottom-4 sm:left-4 sm:right-4 flex items-center justify-between rounded-xl sm:rounded-2xl bg-white/95 px-3 py-2 sm:px-4 sm:py-3 shadow-lg backdrop-blur">
                            <div class="min-w-0 pr-2">
                                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-brand-700">Lauk Renyah</span>
                                <p class="truncate text-xs sm:text-sm font-bold text-stone-900">Tempe Goreng Tepung Crispy</p>
                            </div>
                            <span class="shrink-0 rounded-lg sm:rounded-xl bg-brand-600 px-2.5 py-1 sm:px-3 sm:py-1.5 text-[10px] sm:text-xs font-bold text-white shadow">Garing</span>
                        </div>
                    </div>

                    {{-- Slide 3 --}}
                    <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 pointer-events-none">
                        <img
                            src="{{ asset('storage/menus/terong-goreng-tepung.jpeg') }}"
                            alt="Terong Goreng Tepung Crispy"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-950/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 sm:bottom-4 sm:left-4 sm:right-4 flex items-center justify-between rounded-xl sm:rounded-2xl bg-white/95 px-3 py-2 sm:px-4 sm:py-3 shadow-lg backdrop-blur">
                            <div class="min-w-0 pr-2">
                                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-brand-700">Pelengkap Nikmat</span>
                                <p class="truncate text-xs sm:text-sm font-bold text-stone-900">Terong Goreng Tepung Crispy</p>
                            </div>
                            <span class="shrink-0 rounded-lg sm:rounded-xl bg-brand-600 px-2.5 py-1 sm:px-3 sm:py-1.5 text-[10px] sm:text-xs font-bold text-white shadow">Gurih</span>
                        </div>
                    </div>

                    {{-- Indikator Slide (Dot) --}}
                    <div class="absolute top-3 right-3 sm:top-4 sm:right-4 z-10 flex items-center gap-1.5 rounded-full bg-stone-900/60 px-2.5 py-1 sm:px-3 sm:py-1.5 backdrop-blur">
                        <button type="button" aria-label="Slide 1" class="hero-dot h-2 w-5 sm:w-6 rounded-full bg-white transition-all duration-300" onclick="goToHeroSlide(0)"></button>
                        <button type="button" aria-label="Slide 2" class="hero-dot h-2 w-2 rounded-full bg-white/50 transition-all duration-300" onclick="goToHeroSlide(1)"></button>
                        <button type="button" aria-label="Slide 3" class="hero-dot h-2 w-2 rounded-full bg-white/50 transition-all duration-300" onclick="goToHeroSlide(2)"></button>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- Katalog Menu Responsif --}}
    <section id="menu" class="mx-auto max-w-7xl px-4 py-10 sm:py-12 sm:px-6 lg:px-8">
        <div class="mb-6 sm:mb-8 flex flex-col justify-between gap-3 sm:gap-4 md:flex-row md:items-end">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600">
                    🍗 Daftar Menu Makanan & Minuman
                </span>
                <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-stone-900">
                    Menu Pilihan Hari Ini
                </h2>
                <p class="mt-1 text-xs sm:text-sm text-stone-500">
                    Klik <strong>"Pesan Sekarang"</strong> untuk menambahkan menu ke dalam satu pesanan.
                </p>
            </div>

            <button
                type="button"
                onclick="bukaKeranjang()"
                class="self-start md:self-auto inline-flex items-center gap-2 rounded-xl bg-stone-900 px-3.5 py-2 sm:px-4 sm:py-2 text-xs font-semibold text-white shadow transition hover:bg-stone-800 active:scale-95"
            >
                <span>🛒 Lihat Daftar Pesanan</span>
                <span id="quickCartCount" class="rounded-full bg-brand-600 px-2 py-0.5 text-[11px] font-bold text-white">0</span>
            </button>
        </div>

        {{-- Form Pencarian Menu Makanan & Minuman --}}
        <div class="mb-8">
            <form action="{{ route('katalog') }}#menu" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 max-w-xl">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-stone-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari makanan atau minuman (cth: Ayam, Tempe, Es)..."
                        class="w-full rounded-xl border border-stone-300 bg-white pl-10 pr-9 py-2.5 text-xs sm:text-sm text-stone-900 placeholder:text-stone-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200 transition"
                    >
                    @if(request('search'))
                        <a href="{{ route('katalog') }}#menu" class="absolute inset-y-0 right-0 flex items-center pr-3 text-stone-400 hover:text-stone-700" title="Hapus pencarian">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button
                        type="submit"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow-md transition active:scale-95"
                    >
                        <span>Cari</span>
                    </button>

                    @if(request('search'))
                        <a
                            href="{{ route('katalog') }}#menu"
                            class="inline-flex items-center justify-center rounded-xl border border-stone-300 bg-white hover:bg-stone-50 px-4 py-2.5 text-xs sm:text-sm font-semibold text-stone-700 shadow-sm transition active:scale-95"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if(request('search'))
                <p class="mt-2.5 text-xs text-stone-500">
                    Menampilkan hasil pencarian untuk: <strong class="text-brand-800 font-bold">"{{ request('search') }}"</strong>
                    ({{ method_exists($menus, 'total') ? $menus->total() : $menus->count() }} menu ditemukan)
                </p>
            @endif
        </div>

        {{-- Grid Daftar Menu --}}
        <div class="grid grid-cols-1 gap-5 sm:gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($menus as $menu)
                <div class="flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    @if ($menu->gambar)
                        <img
                            src="{{ asset('storage/' . $menu->gambar) }}"
                            alt="{{ $menu->nama }}"
                            class="h-48 sm:h-56 w-full object-cover"
                            loading="lazy"
                        >
                    @else
                        <div class="flex h-48 sm:h-56 w-full items-center justify-center bg-brand-50 text-4xl sm:text-5xl">
                            🍽️
                        </div>
                    @endif

                    <div class="flex flex-1 flex-col justify-between p-4 sm:p-5">
                        <div>
                            <span class="text-[11px] sm:text-xs font-bold uppercase text-brand-600">
                                Menu Dapur Mama Rina
                            </span>
                            <h3 class="mt-1 text-base sm:text-lg font-bold text-stone-900 leading-snug">
                                {{ $menu->nama }}
                            </h3>
                            <p class="mt-2 line-clamp-3 text-xs sm:text-sm text-stone-500 leading-relaxed">
                                {{ $menu->deskripsi ?: 'Menu lezat dari Dapur Mama Rina.' }}
                            </p>
                        </div>

                        <div class="mt-4 border-t border-stone-100 pt-3.5 sm:pt-4">
                            <div class="mb-3 sm:mb-4 flex items-center justify-between gap-2">
                                <span class="text-base sm:text-lg font-extrabold text-stone-900">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </span>

                                @if ($menu->is_available)
                                    <span class="rounded-full bg-brand-100 px-2.5 py-0.5 sm:px-3 sm:py-1 text-[11px] sm:text-xs font-semibold text-brand-700">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-2.5 py-0.5 sm:px-3 sm:py-1 text-[11px] sm:text-xs font-semibold text-red-700">
                                        Habis
                                    </span>
                                @endif
                            </div>

                            @if ($menu->is_available)
                                <button
                                    type="button"
                                    onclick="tambahKePesanan({{ $menu->id }}, '{{ addslashes($menu->nama) }}', {{ $menu->harga }}, '{{ $menu->gambar ? asset('storage/' . $menu->gambar) : '' }}')"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 sm:py-3 text-center text-xs sm:text-sm font-bold text-white shadow-md transition duration-200 hover:bg-brand-700 active:scale-95"
                                >
                                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    Pesan Sekarang
                                </button>
                            @else
                                <button
                                    type="button"
                                    disabled
                                    class="w-full cursor-not-allowed rounded-xl bg-stone-200 px-4 py-2.5 sm:py-3 text-xs sm:text-sm font-bold text-stone-500"
                                >
                                    Menu Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-stone-300 bg-white px-6 py-12 sm:py-14 text-center">
                    <div class="mb-3 text-4xl sm:text-5xl">
                        {{ request('search') ? '🔍' : '🍽️' }}
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-stone-800">
                        {{ request('search') ? 'Menu Tidak Ditemukan' : 'Belum Ada Menu' }}
                    </h3>
                    <p class="mt-2 text-xs sm:text-sm text-stone-500 max-w-sm mx-auto">
                        @if(request('search'))
                            Tidak ada menu makanan atau minuman yang cocok dengan kata kunci <strong class="text-stone-700">"{{ request('search') }}"</strong>.
                        @else
                            Menu yang tersedia akan ditampilkan di sini.
                        @endif
                    </p>

                    @if(request('search'))
                        <a
                            href="{{ route('katalog') }}#menu"
                            class="mt-4 sm:mt-5 inline-flex items-center gap-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow transition active:scale-95"
                        >
                            ← Lihat Semua Menu
                        </a>
                    @elseif(auth()->check())
                        <a
                            href="{{ route('menu.create') }}"
                            class="mt-4 sm:mt-5 inline-flex rounded-xl bg-brand-600 px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-bold text-white hover:bg-brand-700"
                        >
                            + Tambah Menu
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        {{-- Pagination Responsif Anti-Crash --}}
        @if (method_exists($menus, 'hasPages') && $menus->hasPages())
            <div class="mt-10 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-stone-200 pt-6">
                <p class="text-xs text-stone-500 order-2 sm:order-1">
                    Menampilkan <span class="font-bold text-stone-800">{{ method_exists($menus, 'firstItem') ? ($menus->firstItem() ?? 0) : 1 }}</span> - <span class="font-bold text-stone-800">{{ method_exists($menus, 'lastItem') ? ($menus->lastItem() ?? 0) : $menus->count() }}</span> dari <span class="font-bold text-stone-800">{{ method_exists($menus, 'total') ? $menus->total() : $menus->count() }}</span> menu
                </p>

                <div class="flex items-center gap-1.5 order-1 sm:order-2">
                    @if ($menus->onFirstPage())
                        <span class="inline-flex items-center gap-1 rounded-xl border border-stone-200 bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-400 cursor-not-allowed">
                            ← <span class="hidden sm:inline">Sebelumnya</span>
                        </span>
                    @else
                        <a href="{{ $menus->previousPageUrl() }}#menu" class="inline-flex items-center gap-1 rounded-xl border border-stone-300 bg-white px-3 py-2 text-xs font-bold text-stone-700 shadow-sm transition hover:bg-brand-50 hover:text-brand-700 hover:border-brand-200 active:scale-95">
                            ← <span class="hidden sm:inline">Sebelumnya</span>
                        </a>
                    @endif

                    @foreach ($menus->getUrlRange(max(1, $menus->currentPage() - 2), min($menus->lastPage(), $menus->currentPage() + 2)) as $page => $url)
                        @if ($page == $menus->currentPage())
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-xs font-black text-white shadow-md">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}#menu" class="flex h-9 w-9 items-center justify-center rounded-xl border border-stone-300 bg-white text-xs font-bold text-stone-700 shadow-sm transition hover:bg-stone-50 hover:border-brand-300 hover:text-brand-700 active:scale-95">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    @if ($menus->hasMorePages())
                        <a href="{{ $menus->nextPageUrl() }}#menu" class="inline-flex items-center gap-1 rounded-xl border border-stone-300 bg-white px-3 py-2 text-xs font-bold text-stone-700 shadow-sm transition hover:bg-brand-50 hover:text-brand-700 hover:border-brand-200 active:scale-95">
                            <span class="hidden sm:inline">Selanjutnya</span> →
                        </a>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-xl border border-stone-200 bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-400 cursor-not-allowed">
                            <span class="hidden sm:inline">Selanjutnya</span> →
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </section>

    {{-- Cara Pemesanan --}}
    <section id="cara-pesan" class="bg-white py-10 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 sm:mb-10 text-center">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600">
                    Mudah & Cepat
                </span>
                <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-stone-900">
                    Cara Pemesanan
                </h2>
                <p class="mt-2 text-xs sm:text-sm text-stone-500 max-w-md mx-auto">
                    Bisa memesan lebih dari satu menu sekaligus dalam sekali transaksi.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-stone-200 p-5 sm:p-6 text-center">
                    <div class="mx-auto mb-3 sm:mb-4 flex h-12 w-12 sm:h-14 sm:w-14 items-center justify-center rounded-2xl bg-brand-100 text-xl sm:text-2xl">
                        🍱
                    </div>
                    <h3 class="text-base font-bold text-stone-900">1. Pilih Menu</h3>
                    <p class="mt-2 text-xs sm:text-sm text-stone-500 leading-relaxed">
                        Klik tombol <strong>Pesan Sekarang</strong> pada menu-menu yang ingin kamu santap.
                    </p>
                </div>

                <div class="rounded-2xl border border-stone-200 p-5 sm:p-6 text-center">
                    <div class="mx-auto mb-3 sm:mb-4 flex h-12 w-12 sm:h-14 sm:w-14 items-center justify-center rounded-2xl bg-brand-100 text-xl sm:text-2xl">
                        📝
                    </div>
                    <h3 class="text-base font-bold text-stone-900">2. Atur Porsi & Data Diri</h3>
                    <p class="mt-2 text-xs sm:text-sm text-stone-500 leading-relaxed">
                        Buka keranjang pesanan, sesuaikan jumlah porsi tiap menu, dan masukkan namamu.
                    </p>
                </div>

                <div class="rounded-2xl border border-stone-200 p-5 sm:p-6 text-center">
                    <div class="mx-auto mb-3 sm:mb-4 flex h-12 w-12 sm:h-14 sm:w-14 items-center justify-center rounded-2xl bg-brand-100 text-xl sm:text-2xl">
                        🛵
                    </div>
                    <h3 class="text-base font-bold text-stone-900">3. Konfirmasi Pesanan</h3>
                    <p class="mt-2 text-xs sm:text-sm text-stone-500 leading-relaxed">
                        Pesanan tersimpan dengan status pending dan siap diproses oleh Dapur Mama Rina.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Lokasi Kami --}}
    <section id="lokasi" class="bg-stone-50 py-10 sm:py-14">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl sm:rounded-3xl border border-stone-200 bg-white p-5 sm:p-8 shadow-sm">
                <div class="mb-6 text-center">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600">
                        Lokasi
                    </span>
                    <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-stone-900">
                        Lokasi Dapur Mama Rina
                    </h2>
                </div>

                <div class="grid gap-6 md:grid-cols-[1.2fr_0.8fr] md:items-center">
                    <div class="rounded-xl sm:rounded-2xl border border-stone-200 bg-stone-50 p-4 sm:p-5">
                        <div class="mb-3 flex items-center gap-3">
                            <div class="flex h-10 w-10 sm:h-11 sm:w-11 items-center justify-center rounded-xl bg-brand-100 text-lg sm:text-xl shrink-0">📍</div>
                            <div>
                                <p class="text-xs sm:text-sm font-semibold uppercase tracking-wide text-stone-500">Alamat</p>
                                <p class="text-base sm:text-lg font-bold text-stone-900">Dapur Mama Rina</p>
                            </div>
                        </div>

                        <p class="text-xs sm:text-base leading-relaxed text-stone-600 break-words">
                            633H+3QM, Padang Sakti, Kec. Muara Satu, Kota Lhokseumawe, Aceh 24355
                        </p>

                        {{-- Info Jam Operasional --}}
                        <div class="mt-4 rounded-xl border border-brand-200 bg-brand-50/70 p-3.5">
                            <div class="flex items-center gap-2 text-xs sm:text-sm font-bold text-brand-800">
                                <span>🕒</span>
                                <span>Jam Buka & Tutup</span>
                            </div>
                            <p class="mt-1 text-xs sm:text-sm text-stone-700">
                                Senin – Sabtu: <strong class="text-brand-700">10.00 – 21.00 WIB</strong>
                            </p>
                        </div>

                        {{-- Tombol Google Maps & WhatsApp --}}
                        <div class="mt-4 sm:mt-5 flex flex-wrap items-center gap-2.5">
                            <a
                                href="https://www.google.com/maps/search/?api=1&query=633H%2B3QM%2C+Padang+Sakti%2C+Kec.+Muara+Satu%2C+Kota+Lhokseumawe%2C+Aceh+24355"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-xs sm:text-sm font-bold text-white transition hover:bg-brand-700 active:scale-95"
                            >
                                <span>🧭</span>
                                Buka di Google Maps
                            </a>

                            <a
                                href="https://wa.me/6282268601551?text={{ urlencode('Halo Dapur Mama Rina, saya ingin bertanya tentang menu atau pesanan.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs sm:text-sm font-bold text-white shadow-sm transition hover:opacity-90 active:scale-95"
                                style="background-color: #25D366;"
                            >
                                <span>💬</span>
                                Chat WhatsApp
                            </a>
                        </div>

                    </div>

                    <div class="overflow-hidden rounded-xl sm:rounded-2xl border border-stone-200 bg-stone-100 h-56 sm:h-64 md:h-72 w-full">
                        <iframe
                            src="https://www.google.com/maps?q=633H%2B3QM%2C%20Padang%20Sakti%2C%20Kec.%20Muara%20Satu%2C%20Kota%20Lhokseumawe%2C%20Aceh%2024355&output=embed"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi Dapur Mama Rina"
                            class="w-full h-full"
                        ></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-brand-500 bg-brand-600 py-9 text-white">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <div class="mx-auto mb-3 inline-flex rounded-2xl bg-white p-2 shadow-md">
                <img
                    src="{{ asset('storage/menus/logo-dapur-mama-rina.jpeg') }}"
                    alt="Logo Dapur Mama Rina"
                    class="h-14 sm:h-16 w-auto object-contain"
                >
            </div>
            <p class="text-sm sm:text-base font-extrabold text-white">Dapur Mama Rina — Since 2023</p>
            <p class="mt-1 text-xs sm:text-sm font-medium text-brand-100">
                Spesial Ayam Geprek Sambel Ijo
            </p>
            <p class="mt-4 text-[11px] sm:text-xs text-brand-200">
                &copy; {{ date('Y') }} Dapur Mama Rina. Hak cipta dilindungi.
                <a href="{{ route('login') }}" class="ml-2 underline-offset-2 hover:text-white hover:underline">Admin</a>
            </p>
        </div>
    </footer>

    {{-- Floating Bar Ringkasan Pesanan --}}
    <div id="floatingCartBar" class="fixed bottom-3 left-3 right-3 sm:bottom-5 sm:left-4 sm:right-4 z-40 mx-auto hidden max-w-2xl transform transition-all duration-300">
        <div class="flex items-center justify-between gap-2.5 sm:gap-4 rounded-2xl bg-stone-900/95 p-3 sm:p-4 text-white shadow-2xl backdrop-blur border border-stone-700">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <div class="flex h-9 w-9 sm:h-11 sm:w-11 items-center justify-center rounded-xl bg-brand-600 text-base sm:text-lg font-bold shrink-0">
                    🛒
                </div>
                <div class="min-w-0">
                    <p id="floatingCartTitle" class="truncate text-xs sm:text-sm font-bold">0 Menu Dipilih</p>
                    <p id="floatingCartTotal" class="text-[11px] sm:text-xs text-brand-400 font-semibold">Rp 0</p>
                </div>
            </div>
            <button
                type="button"
                onclick="bukaKeranjang()"
                class="shrink-0 flex items-center gap-1.5 rounded-xl bg-brand-600 hover:bg-brand-500 px-3.5 py-2 sm:px-4 sm:py-2.5 text-xs sm:text-sm font-bold text-white shadow transition active:scale-95"
            >
                <span>Lihat Keranjang</span>
                <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </div>
    </div>

    {{-- Slide-Over Drawer Keranjang Pesanan Multi-Menu --}}
    <div id="cartBackdrop" onclick="tutupKeranjang()" class="fixed inset-0 z-50 hidden bg-stone-950/60 backdrop-blur-xs opacity-0 transition-opacity duration-300"></div>

    <aside id="cartDrawer" class="fixed bottom-0 right-0 top-0 z-50 flex w-full sm:max-w-md translate-x-full flex-col border-l border-stone-200 bg-white shadow-2xl transition-transform duration-300">
        <div class="flex items-center justify-between border-b border-stone-200 bg-stone-50 px-4 sm:px-5 py-3.5 sm:py-4">
            <div>
                <h3 class="text-base sm:text-lg font-extrabold text-stone-900">Keranjang Pesanan</h3>
                <p class="text-[11px] sm:text-xs text-stone-500">Pesan banyak menu dalam 1 transaksi</p>
            </div>
            <button type="button" onclick="tutupKeranjang()" class="rounded-xl p-2 text-stone-400 hover:bg-stone-200 hover:text-stone-700 transition" aria-label="Tutup Keranjang">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-4 sm:p-5">
            <div id="cartEmptyState" class="py-10 sm:py-12 text-center text-stone-500">
                <div class="mb-3 text-4xl sm:text-5xl">🛒</div>
                <p class="text-xs sm:text-sm font-bold text-stone-700">Keranjang masih kosong</p>
                <p class="mt-1 text-[11px] sm:text-xs text-stone-400 leading-relaxed max-w-xs mx-auto">
                    Silakan klik tombol <strong>"Pesan Sekarang"</strong> pada menu yang ingin kamu pesan.
                </p>
            </div>

            <div id="cartItemsContainer" class="space-y-2.5 sm:space-y-3"></div>

            <form id="multiOrderForm" action="{{ route('order.store') }}" method="POST" class="mt-5 sm:mt-6 hidden border-t border-stone-200 pt-4 sm:pt-5 space-y-3.5 sm:space-y-4">
                @csrf

                <div id="hiddenItemsContainer"></div>

                <div>
                    <label for="inputNamaPelanggan" class="block text-xs font-bold text-stone-700 mb-1">
                        Nama Pemesan <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="inputNamaPelanggan"
                        type="text"
                        name="nama_pelanggan"
                        required
                        placeholder="Masukkan nama lengkap kamu"
                        class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs sm:text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200"
                    >
                </div>

                <div>
                    <label for="selectMetodePembayaran" class="block text-xs font-bold text-stone-700 mb-1">
                        Metode Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="selectMetodePembayaran"
                        name="metode_pembayaran"
                        required
                        class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-xs sm:text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200"
                    >
                        <option value="tunai">💵 Bayar Tunai di Tempat (Cash)</option>
                        <option value="qris">📱 QRIS Instan</option>
                    </select>
                </div>

                <div class="rounded-xl bg-brand-50 border border-brand-200 p-3 sm:p-3.5 text-xs text-brand-900 leading-relaxed">
                    💡 Semua menu di atas akan diproses dalam <strong>1 nomor pesanan</strong> dengan status <strong>Pending</strong>.
                </div>
            </form>
        </div>

        <div id="cartFooterArea" class="border-t border-stone-200 bg-stone-50 p-4 sm:p-5 space-y-2.5 sm:space-y-3">
            <div class="flex items-center justify-between text-xs text-stone-500">
                <span>Total Porsi:</span>
                <span id="drawerTotalItems" class="font-bold text-stone-800">0 Porsi</span>
            </div>
            <div class="flex items-center justify-between border-t border-stone-200 pt-2 text-sm sm:text-base font-extrabold text-stone-900">
                <span>Total Bayar:</span>
                <span id="drawerTotalPrice" class="text-base sm:text-lg text-brand-700">Rp 0</span>
            </div>

            <button
                id="btnSubmitMultiOrder"
                type="button"
                onclick="submitMultiOrder()"
                disabled
                class="w-full rounded-xl bg-brand-600 py-3 sm:py-3.5 px-4 text-center text-xs sm:text-sm font-bold text-white shadow-lg shadow-brand-600/20 transition hover:bg-brand-700 disabled:cursor-not-allowed disabled:bg-stone-300 active:scale-95"
            >
                Konfirmasi Pesanan Sekarang
            </button>
        </div>
    </aside>

    {{-- Toast Notifikasi --}}
    <div id="toastNotification" class="fixed top-4 right-4 sm:top-6 sm:right-6 z-50 hidden rounded-2xl bg-stone-900 text-white px-3.5 py-2.5 sm:px-4 sm:py-3 shadow-2xl border border-stone-700 text-xs sm:text-sm font-semibold animate-toast">
        <span id="toastMessage"></span>
    </div>

    {{-- Script Slider, Keranjang Multi-Menu (Tersimpan Antar Halaman) & Suara --}}
    <script>
        // 1. Slider Gambar Hero
        let currentHeroSlide = 0;
        const heroSlides = document.querySelectorAll('.hero-slide');
        const heroDots = document.querySelectorAll('.hero-dot');
        let heroSlideTimer = null;

        function showHeroSlide(index) {
            if (!heroSlides.length) return;
            currentHeroSlide = (index + heroSlides.length) % heroSlides.length;

            heroSlides.forEach((slide, idx) => {
                if (idx === currentHeroSlide) {
                    slide.classList.remove('opacity-0', 'pointer-events-none');
                    slide.classList.add('opacity-100');
                } else {
                    slide.classList.remove('opacity-100');
                    slide.classList.add('opacity-0', 'pointer-events-none');
                }
            });

            heroDots.forEach((dot, idx) => {
                if (idx === currentHeroSlide) {
                    dot.className = 'hero-dot h-2 w-5 sm:w-6 rounded-full bg-white transition-all duration-300';
                } else {
                    dot.className = 'hero-dot h-2 w-2 rounded-full bg-white/50 transition-all duration-300';
                }
            });
        }

        function goToHeroSlide(index) {
            showHeroSlide(index);
            resetHeroTimer();
        }

        function resetHeroTimer() {
            if (heroSlideTimer) clearInterval(heroSlideTimer);
            heroSlideTimer = setInterval(() => {
                showHeroSlide(currentHeroSlide + 1);
            }, 3500);
        }

        // 2. Sistem Keranjang Pesanan Multi-Menu (Tersimpan di localStorage)
        const KUNCI_KERANJANG = 'dmr_keranjang_pesanan';
        let keranjangPesanan = [];

        try {
            const dataTersimpan = localStorage.getItem(KUNCI_KERANJANG);
            if (dataTersimpan) {
                const hasil = JSON.parse(dataTersimpan);
                if (Array.isArray(hasil)) keranjangPesanan = hasil;
            }
        } catch (e) {
            keranjangPesanan = [];
        }

        function simpanKeranjangKeStorage() {
            try {
                localStorage.setItem(KUNCI_KERANJANG, JSON.stringify(keranjangPesanan));
            } catch (e) {}
        }

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        function munculkanToast(pesan) {
            const toast = document.getElementById('toastNotification');
            const msg = document.getElementById('toastMessage');
            msg.innerHTML = pesan;
            toast.classList.remove('hidden');

            setTimeout(() => {
                toast.classList.add('hidden');
            }, 2500);
        }

        function tambahKePesanan(menuId, namaMenu, harga, gambarUrl) {
            suaraTambahMenu();
            const existing = keranjangPesanan.find(item => item.id === menuId);
            if (existing) {
                existing.jumlah += 1;
            } else {
                keranjangPesanan.push({
                    id: menuId,
                    nama: namaMenu,
                    harga: Number(harga),
                    gambar: gambarUrl,
                    jumlah: 1
                });
            }

            perbaruiTampilanKeranjang();
            munculkanToast(`✅ <strong>${namaMenu}</strong> ditambahkan ke pesanan!`);
        }

        function ubahJumlahItem(menuId, delta) {
            suaraKlikRingan();
            const idx = keranjangPesanan.findIndex(item => item.id === menuId);
            if (idx === -1) return;

            keranjangPesanan[idx].jumlah += delta;
            if (keranjangPesanan[idx].jumlah <= 0) {
                keranjangPesanan.splice(idx, 1);
            }

            perbaruiTampilanKeranjang();
        }

        function hapusItem(menuId) {
            suaraHapus();
            keranjangPesanan = keranjangPesanan.filter(item => item.id !== menuId);
            perbaruiTampilanKeranjang();
        }

        function perbaruiTampilanKeranjang() {
            simpanKeranjangKeStorage();
            const container = document.getElementById('cartItemsContainer');
            const emptyState = document.getElementById('cartEmptyState');
            const form = document.getElementById('multiOrderForm');
            const navBadge = document.getElementById('navCartCount');
            const quickBadge = document.getElementById('quickCartCount');
            const floatingBar = document.getElementById('floatingCartBar');
            const floatingTitle = document.getElementById('floatingCartTitle');
            const floatingTotal = document.getElementById('floatingCartTotal');
            const drawerItems = document.getElementById('drawerTotalItems');
            const drawerTotal = document.getElementById('drawerTotalPrice');
            const submitBtn = document.getElementById('btnSubmitMultiOrder');
            const hiddenInputsContainer = document.getElementById('hiddenItemsContainer');

            const totalItemCount = keranjangPesanan.reduce((sum, it) => sum + it.jumlah, 0);
            let totalHarga = 0;

            if (navBadge) navBadge.textContent = totalItemCount;
            if (quickBadge) quickBadge.textContent = totalItemCount;

            if (keranjangPesanan.length === 0) {
                emptyState.classList.remove('hidden');
                form.classList.add('hidden');
                floatingBar.classList.add('hidden');
                container.innerHTML = '';
                hiddenInputsContainer.innerHTML = '';
                drawerItems.textContent = '0 Porsi';
                drawerTotal.textContent = 'Rp 0';
                submitBtn.disabled = true;
                return;
            }

            emptyState.classList.add('hidden');
            form.classList.remove('hidden');
            floatingBar.classList.remove('hidden');
            submitBtn.disabled = false;

            container.innerHTML = keranjangPesanan.map(item => {
                const subtotal = item.harga * item.jumlah;
                totalHarga += subtotal;

                return `
                    <div class="flex items-center gap-2.5 sm:gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-2.5 sm:p-3">
                        <div class="flex h-12 w-12 sm:h-14 sm:w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-stone-200">
                            ${item.gambar ? `<img src="${item.gambar}" alt="${item.nama}" class="h-full w-full object-cover">` : `<span class="text-lg sm:text-xl">🍽️</span>`}
                        </div>
                        <div class="flex-1 min-w-0 pr-1">
                            <h4 class="truncate text-xs font-bold text-stone-900">${item.nama}</h4>
                            <p class="text-xs font-semibold text-brand-700 mt-0.5">${formatRupiah(item.harga)}</p>
                            <p class="text-[10px] sm:text-[11px] text-stone-400">Sub: ${formatRupiah(subtotal)}</p>
                        </div>
                        <div class="flex items-center gap-1 sm:gap-1.5 shrink-0">
                            <button type="button" onclick="ubahJumlahItem(${item.id}, -1)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-stone-300 bg-white text-xs font-bold text-stone-700 hover:bg-stone-100 active:scale-95">-</button>
                            <span class="w-5 text-center text-xs font-extrabold text-stone-900">${item.jumlah}</span>
                            <button type="button" onclick="ubahJumlahItem(${item.id}, 1)" class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-600 text-xs font-bold text-white hover:bg-brand-700 active:scale-95">+</button>
                            <button type="button" onclick="hapusItem(${item.id})" class="ml-1 p-1 text-stone-400 hover:text-red-500 active:scale-95" title="Hapus menu">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');

            hiddenInputsContainer.innerHTML = keranjangPesanan.map((item, idx) => `
                <input type="hidden" name="items[${idx}][menu_id]" value="${item.id}">
                <input type="hidden" name="items[${idx}][jumlah]" value="${item.jumlah}">
            `).join('');

            drawerItems.textContent = `${totalItemCount} Porsi (${keranjangPesanan.length} Menu)`;
            drawerTotal.textContent = formatRupiah(totalHarga);
            floatingTitle.textContent = `${keranjangPesanan.length} Menu (${totalItemCount} Porsi)`;
            floatingTotal.textContent = formatRupiah(totalHarga);
        }

        function bukaKeranjang() {
            suaraKlikRingan();
            const backdrop = document.getElementById('cartBackdrop');
            const drawer = document.getElementById('cartDrawer');

            backdrop.classList.remove('hidden');
            setTimeout(() => {
                backdrop.classList.remove('opacity-0');
                drawer.classList.remove('translate-x-full');
            }, 10);
        }

        function tutupKeranjang() {
            const backdrop = document.getElementById('cartBackdrop');
            const drawer = document.getElementById('cartDrawer');

            backdrop.classList.add('opacity-0');
            drawer.classList.add('translate-x-full');

            setTimeout(() => {
                backdrop.classList.add('hidden');
            }, 300);
        }

        // 3. Engine Suara Interaktif (Audio Asli WAV)
        let audioCtx = null;
        let suaraAktif = localStorage.getItem('dmr_suara_aktif') !== 'false';
        let sambutanSudahDiputar = false;
        let sedangMengirimPesanan = false;

        const audioSambutan = new Audio("{{ asset('audio/selamat_datang.wav') }}");
        const audioTerimaKasih = new Audio("{{ asset('audio/terima_kasih.wav') }}");
        audioSambutan.preload = 'auto';
        audioTerimaKasih.preload = 'auto';

        function getAudioContext() {
            if (!audioCtx) {
                const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                if (AudioContextClass) audioCtx = new AudioContextClass();
            }
            if (audioCtx && audioCtx.state === 'suspended') {
                audioCtx.resume().catch(() => {});
            }
            return audioCtx;
        }

        function mainkanNada(frekuensi, durasi = 0.12, tipe = 'sine', volume = 0.10, tunda = 0) {
            if (!suaraAktif) return;
            const ctx = getAudioContext();
            if (!ctx) return;

            const mulai = ctx.currentTime + tunda;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = tipe;
            osc.frequency.setValueAtTime(frekuensi, mulai);
            gain.gain.setValueAtTime(0.001, mulai);
            gain.gain.exponentialRampToValueAtTime(volume, mulai + 0.015);
            gain.gain.exponentialRampToValueAtTime(0.001, mulai + durasi);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(mulai);
            osc.stop(mulai + durasi + 0.02);
        }

        function suaraTambahMenu() {
            mainkanNada(587.33, 0.09, 'triangle', 0.11, 0.00);
            mainkanNada(880.00, 0.14, 'sine', 0.11, 0.06);
        }
        function suaraKlikRingan() {
            mainkanNada(660, 0.06, 'sine', 0.07, 0.00);
        }
        function suaraHapus() {
            mainkanNada(360, 0.09, 'sine', 0.08, 0.00);
            mainkanNada(260, 0.12, 'sine', 0.08, 0.06);
        }
        function suaraPeringatan() {
            mainkanNada(240, 0.12, 'sawtooth', 0.06, 0.00);
            mainkanNada(200, 0.15, 'sawtooth', 0.06, 0.10);
        }

        function sembunyikanBannerSambutan() {
            const btn = document.getElementById('bannerSuaraSambutan');
            if (btn) btn.remove();
        }

        function tampilkanBannerSambutan() {
            if (document.getElementById('bannerSuaraSambutan') || sambutanSudahDiputar || !suaraAktif) return;
            const btn = document.createElement('button');
            btn.id = 'bannerSuaraSambutan';
            btn.type = 'button';
            btn.className = 'fixed bottom-4 left-1/2 -translate-x-1/2 z-[9999] flex items-center gap-2 px-4 py-2.5 rounded-full bg-brand-600 text-white text-xs sm:text-sm font-medium shadow-lg hover:bg-brand-700 transition-all';
            btn.innerHTML = '<span>🔊</span><span>Ketuk untuk dengar sapaan Dapur Mama Rina</span>';
            btn.onclick = () => putarSuaraSambutan();
            document.body.appendChild(btn);
        }

        function putarSuaraSambutan() {
            if (!suaraAktif || sambutanSudahDiputar) return;
            audioSambutan.currentTime = 0;
            const playPromise = audioSambutan.play();
            if (playPromise !== undefined) {
                playPromise.then(() => {
                    sambutanSudahDiputar = true;
                    sembunyikanBannerSambutan();
                }).catch(() => {
                    tampilkanBannerSambutan();
                });
            }
        }

        function perbaruiIkonSuara() {
            const ikon = document.getElementById('ikonSuara');
            if (ikon) ikon.textContent = suaraAktif ? '🔊' : '🔇';
        }

        function toggleSuara() {
            suaraAktif = !suaraAktif;
            localStorage.setItem('dmr_suara_aktif', suaraAktif);
            perbaruiIkonSuara();
            if (!suaraAktif) {
                audioSambutan.pause();
                audioTerimaKasih.pause();
                sembunyikanBannerSambutan();
            } else {
                getAudioContext();
                suaraKlikRingan();
            }
        }

        function inisialisasiSuaraSambutan() {
            perbaruiIkonSuara();
            if (!suaraAktif) return;

            putarSuaraSambutan();

            const picuPertama = () => {
                if (!sambutanSudahDiputar && !sedangMengirimPesanan) {
                    putarSuaraSambutan();
                }
                window.removeEventListener('pointerdown', picuPertama);
                window.removeEventListener('keydown', picuPertama);
            };
            window.addEventListener('pointerdown', picuPertama, { once: true });
            window.addEventListener('keydown', picuPertama, { once: true });
        }

        function submitMultiOrder() {
            if (sedangMengirimPesanan) return;

            if (keranjangPesanan.length === 0) {
                suaraPeringatan();
                alert('Daftar pesanan kamu masih kosong. Silakan pilih menu terlebih dahulu.');
                return;
            }

            const inputNama = document.getElementById('inputNamaPelanggan');
            if (!inputNama.value.trim()) {
                suaraPeringatan();
                inputNama.focus();
                alert('Mohon isi nama pelanggan terlebih dahulu.');
                return;
            }

            sedangMengirimPesanan = true;
            sambutanSudahDiputar = true;
            audioSambutan.pause();
            sembunyikanBannerSambutan();

            const kirimForm = (() => {
                let sudahKirim = false;
                return () => {
                    if (!sudahKirim) {
                        sudahKirim = true;
                        localStorage.removeItem(KUNCI_KERANJANG);
                        document.getElementById('multiOrderForm').submit();
                    }
                };
            })();

            if (!suaraAktif) {
                kirimForm();
                return;
            }

            const batasTunggu = setTimeout(kirimForm, 3500);

            audioTerimaKasih.currentTime = 0;
            audioTerimaKasih.onended = () => {
                clearTimeout(batasTunggu);
                kirimForm();
            };
            audioTerimaKasih.onerror = () => {
                clearTimeout(batasTunggu);
                kirimForm();
            };

            const playPromise = audioTerimaKasih.play();
            if (playPromise !== undefined) {
                playPromise.catch(() => {
                    clearTimeout(batasTunggu);
                    kirimForm();
                });
            }
        }

        // 4. Inisialisasi saat halaman siap
        function inisialisasiHalaman() {
            resetHeroTimer();
            perbaruiTampilanKeranjang();
            inisialisasiSuaraSambutan();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', inisialisasiHalaman);
        } else {
            inisialisasiHalaman();
        }
    </script>
</body>
</html>
