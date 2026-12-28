<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Dapur Mama Rina</title>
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
</head>
<body class="min-h-screen flex flex-col justify-center items-center px-4 py-8"
      style="background: linear-gradient(135deg, #f2f7ef 0%, #ffffff 50%, #e0eed9 100%);">

    <div class="w-full max-w-md">
        {{-- Kartu Login --}}
        <div class="bg-white rounded-3xl shadow-xl border overflow-hidden" style="border-color: #c2dfb5;">
            {{-- Header Hijau Brand --}}
            <div class="px-8 pt-8 pb-6 text-center" style="background-color: #2d531a;">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold mb-3"
                     style="background-color: rgba(255, 255, 255, 0.16); color: #e0eed9;">
                    <span>🌶️</span>
                    <span>Panel Admin Warung</span>
                </div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight">
                    Dapur Mama Rina
                </h1>
                <p class="text-xs mt-1" style="color: #c2dfb5;">
                    Spesial Ayam Geprek Sambel Ijo • Since 2023
                </p>
            </div>

            {{-- Form Login --}}
            <div class="p-7 sm:p-8">
                @if (session('status'))
                    <div class="mb-4 rounded-xl px-4 py-3 text-sm font-medium border"
                         style="background-color: #e0eed9; border-color: #c2dfb5; color: #19300e;">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-stone-700 mb-1.5">
                            Email Admin
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               required autofocus autocomplete="username"
                               placeholder="admin@warung.com"
                               class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:border-transparent transition"
                               style="--tw-ring-color: #2d531a;">
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-stone-700 mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input id="password" type="password" name="password"
                                   required autocomplete="current-password"
                                   placeholder="Masukkan kata sandi"
                                   class="w-full rounded-xl border border-stone-300 px-4 py-2.5 pr-11 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:border-transparent transition"
                                   style="--tw-ring-color: #2d531a;">
                            <button type="button" onclick="togglePassword()"
                                    id="btnTogglePass"
                                    title="Tampilkan/Sembunyikan kata sandi"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 text-base">
                                👁️
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember Me & Lupa Password --}}
                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer text-stone-600">
                            <input id="remember_me" type="checkbox" name="remember"
                                   class="rounded border-stone-300 accent-[#2d531a]">
                            <span>Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="font-medium hover:underline" style="color: #2d531a;">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    {{-- Tombol Masuk --}}
                    <button type="submit"
                            class="w-full py-3 px-4 rounded-xl text-white font-bold text-sm shadow-md transition hover:opacity-90 cursor-pointer"
                            style="background-color: #2d531a;">
                        Masuk ke Panel Admin
                    </button>
                </form>
            </div>
        </div>

        {{-- Kembali ke Beranda --}}
        <div class="mt-6 text-center">
            <a href="{{ route('katalog') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold hover:underline"
               style="color: #2d531a;">
                <span>←</span>
                <span>Kembali ke Beranda Pelanggan</span>
            </a>
            <p class="mt-3 text-xs text-stone-400">
                © {{ date('Y') }} Dapur Mama Rina. Hak cipta dilindungi.
            </p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const btn = document.getElementById('btnTogglePass');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁️';
            }
        }
    </script>
</body>
</html>
