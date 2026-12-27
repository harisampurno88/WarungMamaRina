<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('menu.index')" :active="request()->routeIs('menu.*')">
                        Kelola Menu
                    </x-nav-link>

                    <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                        <span class="flex items-center gap-1.5">
                            <span>Pesanan Masuk</span>
                            <span id="badgePesananPending"
                                  class="hidden px-2 py-0.5 text-xs font-bold rounded-full bg-red-600 text-white">0</span>
                        </span>
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('menu.index')" :active="request()->routeIs('menu.*')">
                Kelola Menu
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                <span class="flex items-center gap-2">
                    <span>Pesanan Masuk</span>
                    <span id="badgePesananPendingMobile"
                          class="hidden px-2 py-0.5 text-xs font-bold rounded-full bg-red-600 text-white">0</span>
                </span>
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

{{-- Notifikasi Pop-up Pesanan Baru Masuk --}}
<div id="toastPesananBaru"
     class="hidden fixed bottom-5 right-5 z-50 max-w-sm bg-emerald-800 text-white rounded-2xl shadow-2xl p-4 border border-emerald-600">
    <div class="flex items-start gap-3">
        <span class="text-2xl leading-none">🔔</span>
        <div class="flex-1">
            <p class="font-bold text-sm">Pesanan Baru Masuk!</p>
            <p id="teksToastPesanan" class="text-xs text-emerald-100 mt-1"></p>
            <a href="{{ route('admin.orders.index') }}"
               class="inline-block mt-2.5 px-3 py-1.5 rounded-lg bg-white text-emerald-800 text-xs font-bold hover:bg-emerald-50">
                Lihat Pesanan
            </a>
        </div>
        <button type="button" onclick="document.getElementById('toastPesananBaru').classList.add('hidden')"
                class="text-emerald-200 hover:text-white text-sm">✕</button>
    </div>
</div>

<script>
(function () {
    let lastOrderId = null;

    function bunyiLoncengAdmin() {
        try {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return;
            const ctx = new Ctx();
            [880, 1174.66].forEach((freq, i) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, ctx.currentTime + i * 0.14);
                gain.gain.setValueAtTime(0.001, ctx.currentTime + i * 0.14);
                gain.gain.exponentialRampToValueAtTime(0.15, ctx.currentTime + i * 0.14 + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + i * 0.14 + 0.25);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(ctx.currentTime + i * 0.14);
                osc.stop(ctx.currentTime + i * 0.14 + 0.28);
            });
        } catch (e) {}
    }

    async function cekPesanan() {
        try {
            const res = await fetch("{{ route('admin.orders.checkNew') }}", {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) return;
            const data = await res.json();

            ['badgePesananPending', 'badgePesananPendingMobile'].forEach(id => {
                const badge = document.getElementById(id);
                if (!badge) return;
                if (data.pending_count > 0) {
                    badge.textContent = data.pending_count;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            });

            if (lastOrderId !== null && data.latest_id > lastOrderId) {
                bunyiLoncengAdmin();
                const toast = document.getElementById('toastPesananBaru');
                const teks = document.getElementById('teksToastPesanan');
                if (toast && teks) {
                    const nomor = String(data.latest_id).padStart(5, '0');
                    teks.textContent = `Pesanan #${nomor} dari ${data.latest_customer} (Rp ${data.latest_total})`;
                    toast.classList.remove('hidden');
                }

                if (window.location.pathname.includes('/admin/pesanan')) {
                    setTimeout(() => window.location.reload(), 1800);
                }
            }

            lastOrderId = data.latest_id;
        } catch (e) {}
    }

    cekPesanan();
    setInterval(cekPesanan, 5000);
})();
</script>
