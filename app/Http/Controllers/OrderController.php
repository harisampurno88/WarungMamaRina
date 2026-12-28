<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPushSubscription;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;


class OrderController extends Controller
{
    // Menampilkan form pemesanan
    public function create(Menu $menu)
    {
        if (!$menu->is_available) {
            return redirect()
                ->route('katalog')
                ->with('error', 'Maaf, menu tersebut sedang tidak tersedia.');
        }

        return view('order.create', compact('menu'));
    }

    // Menyimpan pesanan (Mendukung multi-menu sekaligus maupun single-menu)
    public function store(Request $request)
    {
        // 1. Skenario Multi-Item
        if ($request->has('items') && is_array($request->items) && count($request->items) > 0) {
            $validated = $request->validate([
                'nama_pelanggan' => 'required|string|max:255',
                'metode_pembayaran' => 'required|in:tunai,qris',
                'items' => 'required|array|min:1',
                'items.*.menu_id' => 'required|integer|exists:menus,id',
                'items.*.jumlah' => 'required|integer|min:1|max:100',
            ]);

            $order = DB::transaction(function () use ($validated) {
                $totalHarga = 0;
                $orderItemsData = [];

                foreach ($validated['items'] as $item) {
                    $menu = Menu::whereKey($item['menu_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (!$menu->is_available) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'menu' => "Maaf, menu {$menu->nama} sedang tidak tersedia.",
                        ]);
                    }

                    $jumlah = (int) $item['jumlah'];
                    $subtotal = $menu->harga * $jumlah;
                    $totalHarga += $subtotal;

                    $orderItemsData[] = [
                        'menu_id' => $menu->id,
                        'jumlah' => $jumlah,
                        'harga_satuan' => $menu->harga,
                        'subtotal' => $subtotal,
                    ];
                }

                $order = Order::create([
                    'nama_pelanggan' => $validated['nama_pelanggan'],
                    'total_harga' => $totalHarga,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'status' => 'pending',
                ]);

                foreach ($orderItemsData as $itemData) {
                    $itemData['order_id'] = $order->id;
                    OrderItem::create($itemData);
                }

                return $order;
            });

            return redirect()
                ->route('order.show', $order->id)
                ->with('success', 'Pesanan berhasil dibuat untuk ' . count($validated['items']) . ' menu.');
        }

        // 2. Skenario Single-Item (Fallback pemesanan satuan)
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'menu_id' => 'required|integer|exists:menus,id',
            'jumlah' => 'required|integer|min:1|max:100',
            'metode_pembayaran' => 'required|in:tunai,qris',
        ]);

        $order = DB::transaction(function () use ($validated) {
            $menu = Menu::whereKey($validated['menu_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$menu->is_available) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'menu_id' => 'Maaf, menu tersebut sedang tidak tersedia.',
                ]);
            }

            $jumlah = (int) $validated['jumlah'];
            $subtotal = $menu->harga * $jumlah;

            $order = Order::create([
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'total_harga' => $subtotal,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $menu->id,
                'jumlah' => $jumlah,
                'harga_satuan' => $menu->harga,
                'subtotal' => $subtotal,
            ]);

            return $order;
        });

        return redirect()
            ->route('order.show', $order->id)
            ->with('success', 'Pesanan berhasil dicatat.');
    }

    // Menampilkan detail pesanan yang sudah tersimpan
    public function show(Order $order)
    {
        $order->load('orderItems.menu');

        return view('order.show', compact('order'));
    }

    // Halaman daftar pesanan masuk untuk Admin
    public function adminIndex(Request $request)
    {
        $statusFilter = $request->query('status', 'semua');

        $query = Order::with('orderItems.menu')->latest();

        if (in_array($statusFilter, ['pending', 'diproses', 'selesai', 'dibatalkan'])) {
            $query->where('status', $statusFilter);
        }

        $orders = $query->paginate(10)->withQueryString();

        $totalPending = Order::where('status', 'pending')->count();
        $totalDiproses = Order::where('status', 'diproses')->count();
        $totalSelesai = Order::where('status', 'selesai')->count();
        $totalSemua = Order::count();

        $omzetHariIni = Order::where('status', 'selesai')
            ->whereDate('created_at', today())
            ->sum('total_harga');

        $totalOmzet = Order::where('status', 'selesai')
            ->sum('total_harga');

        return view('admin.orders.index', compact(
            'orders',
            'statusFilter',
            'totalPending',
            'totalDiproses',
            'totalSelesai',
            'totalSemua',
            'omzetHariIni',
            'totalOmzet'
        ));
    }

    // Ubah status pesanan oleh Admin
        public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,diproses,selesai,dibatalkan',
        ]);

        $order->update(['status' => $validated['status']]);

        // Kirim Web Push Notification ke browser pelanggan (meski tab sudah ditutup)
        $this->kirimWebPush($order);

        return redirect()->back()->with(
            'success',
            'Status pesanan #' . str_pad($order->id, 5, '0', STR_PAD_LEFT) . ' berhasil diubah menjadi ' . strtoupper($validated['status']) . '.'
        );
    }

    // Endpoint JSON untuk notifikasi real-time di halaman Admin
    public function cekPesananBaru()
    {
        $pendingCount = Order::where('status', 'pending')->count();
        $latest = Order::latest('id')->first();

        return response()->json([
            'pending_count'   => $pendingCount,
            'latest_id'       => $latest ? $latest->id : 0,
            'latest_customer' => $latest ? $latest->nama_pelanggan : null,
            'latest_total'    => $latest ? number_format($latest->total_harga, 0, ',', '.') : '0',
            'latest_status'   => $latest ? $latest->status : null,
        ]);
    }

    // Endpoint JSON untuk update status otomatis di halaman struk pelanggan
    public function cekStatusPelanggan(Order $order)
    {
        return response()->json([
            'status' => $order->status,
        ]);
    }

    
    // Simpan langganan Web Push dari browser pelanggan
    public function subscribePush(Request $request, Order $order)
    {
        $validated = $request->validate([
            'endpoint'   => 'required|string',
            'public_key' => 'required|string',
            'auth_token' => 'required|string',
        ]);

        OrderPushSubscription::updateOrCreate(
            [
                'order_id' => $order->id,
                'endpoint' => $validated['endpoint'],
            ],
            [
                'public_key' => $validated['public_key'],
                'auth_token' => $validated['auth_token'],
            ]
        );

        return response()->json(['status' => 'subscribed']);
    }

    // Kirim notifikasi Web Push saat status pesanan berubah
    protected function kirimWebPush(Order $order): void
    {
        $publicKey = config('services.webpush.public_key');
        $privateKey = config('services.webpush.private_key');
        if (!$publicKey || !$privateKey) {
            \Log::warning('Web Push dibatalkan: VAPID key kosong.');
            return;
        }

        $subscriptions = OrderPushSubscription::where('order_id', $order->id)->get();
        if ($subscriptions->isEmpty()) {
            \Log::info('Web Push: belum ada subscriber untuk pesanan #' . $order->id);
            return;
        }

        $nomor = '#' . str_pad($order->id, 5, '0', STR_PAD_LEFT);
        [$judul, $isi] = match ($order->status) {
            'diproses'   => ["Pesanan {$nomor} Sedang Dimasak 🔥", "Halo {$order->nama_pelanggan}, pesanan Anda sedang dimasak oleh Dapur Mama Rina."],
            'selesai'    => ["Pesanan {$nomor} Sudah Selesai ✅", "Yeay! Makanan Anda sudah siap diambil/disajikan. Selamat menikmati!"],
            'dibatalkan' => ["Pesanan {$nomor} Dibatalkan ❌", "Mohon maaf, pesanan Anda dibatalkan oleh pihak warung."],
            default      => ["Update Pesanan {$nomor}", "Status pesanan Anda sekarang: {$order->status}."],
        };

        try {
            // Parameter ke-4 ['verify' => false] mencegah error SSL cURL di Laragon Windows
            $webPush = new WebPush(
                [
                    'VAPID' => [
                        'subject'    => config('services.webpush.subject'),
                        'publicKey'  => $publicKey,
                        'privateKey' => $privateKey,
                    ],
                ],
                [],
                30,
                ['verify' => config('app.env') === 'production']
            );

            $payload = json_encode([
                'title' => $judul,
                'body'  => $isi,
                'url'   => route('order.show', $order->id),
            ]);

            foreach ($subscriptions as $sub) {
                $webPush->queueNotification(
                    Subscription::create([
                        'endpoint'  => $sub->endpoint,
                        'publicKey' => $sub->public_key,
                        'authToken' => $sub->auth_token,
                    ]),
                    $payload
                );
            }

            foreach ($webPush->flush() as $report) {
                if (!$report->isSuccess()) {
                    \Log::warning('Web Push gagal terkirim: ' . $report->getReason());
                    if ($report->isSubscriptionExpired()) {
                        OrderPushSubscription::where('endpoint', $report->getEndpoint())->delete();
                    }
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('Gagal kirim Web Push: ' . $e->getMessage());
        }
    }


}
