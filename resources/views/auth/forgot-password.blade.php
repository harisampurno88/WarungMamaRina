<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — Dapur Mama Rina</title>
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
        {{-- Kartu Lupa Kata Sandi --}}
        <div class="bg-white rounded-3xl shadow-xl border overflow-hidden" style="border-color: #c2dfb5;">
            {{-- Header Hijau Brand --}}
            <div class="px-8 pt-8 pb-6 text-center" style="background-color: #2d531a;">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold mb-3"
                     style="background-color: rgba(255, 255, 255, 0.16); color: #e0eed9;">
                    <span>🔑</span>
                    <span>Reset Kata Sandi Admin</span>
                </div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight">
                    Dapur Mama Rina
                </h1>
                <p class="text-xs mt-1" style="color: #c2dfb5;">
                    Spesial Ayam Geprek Sambel Ijo • Since 2023
                </p>
            </div>

            {{-- Form Reset --}}
            <div class="p-7 sm:p-8">
                <p class="text-sm text-stone-600 leading-relaxed mb-5">
                    Lupa kata sandi? Tidak masalah. Masukkan alamat email admin yang terdaftar, dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
                </p>

                @if (session('status'))
                    <div class="mb-5 rounded-xl px-4 py-3 text-sm font-medium border flex items-start gap-2"
                         style="background-color: #e0eed9; border-color: #c2dfb5; color: #19300e;">
                        <span>✅</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                    @csrf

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

                    <button type="submit"
                            class="w-full py-3 px-4 rounded-xl text-white font-bold text-sm shadow-md transition hover:opacity-90 cursor-pointer"
                            style="background-color: #2d531a;">
                        Kirim Tautan Reset Kata Sandi
                    </button>
                </form>
            </div>
        </div>

        {{-- Kembali ke Login --}}
        <div class="mt-6 text-center">
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold hover:underline"
               style="color: #2d531a;">
                <span>←</span>
                <span>Kembali ke Halaman Login</span>
            </a>
            <p class="mt-3 text-xs text-stone-400">
                © {{ date('Y') }} Dapur Mama Rina. Hak cipta dilindungi.
            </p>
        </div>
    </div>

</body>
</html>
