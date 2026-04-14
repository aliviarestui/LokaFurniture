<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\User;
use App\Models\ShippingRate;
use App\Models\ProductVariant;
use App\Models\StockLog;
use App\Models\Review;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Tampilan List Pesanan (Admin, Kurir, Customer)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Order::with(['customer', 'kurir'])->latest();

        // Filter status jika ada request
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($user->role === 'admin') {
            $orders = $query->paginate(10)->withQueryString();
            $kurirs = User::where('role', 'kurir')->get();
            return view('orders.index', compact('orders', 'kurirs'));

        } elseif ($user->role === 'kurir') {
            $query->where('kurir_id', $user->id);
            $orders = $query->paginate(10)->withQueryString();
            return view('orders.index', compact('orders'));

        } else {
            $query->where('user_id', $user->id);
            $orders = $query->paginate(10)->withQueryString();
            return view('orders.index', compact('orders'));
        }
    }

    /**
     * Proses Simpan Order (Checkout)
     */
    public function checkout(Request $request)  
    {
        $request->validate([
            'address_id'       => 'required|exists:addresses,id',
            'shipping_rate_id' => 'required|exists:shipping_rates,id',
            'payment_method'   => 'required|in:midtrans,cod',
            'notes'            => 'nullable|string|max:500', 
        ]);

        $userId    = Auth::id();
        $address = Address::with(['province_rel', 'city_rel'])
            ->where('user_id', $userId) // Pastikan milik user yang login
            ->where('id', $request->address_id)
            ->first();

        if (!$address) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Alamat tidak valid atau bukan milik Anda.'], 403);
            }
            return redirect()->back()->with('error', 'Alamat tidak valid.');
        }
        $shipping  = ShippingRate::findOrFail($request->shipping_rate_id);
        
        $cartItems = Cart::where('user_id', $userId)
                        ->where('is_selected', true)
                        ->with(['product', 'variant'])
                        ->get();

        if ($cartItems->isEmpty()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Keranjang kosong'], 422);
            }
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        $address     = Address::with(['province_rel', 'city_rel'])->findOrFail($request->address_id);
        $fullAddress = "{$address->recipient_name} | {$address->phone} | {$address->address}, {$address->city_rel->name}, {$address->province_rel->name}";

        try {
            $result = DB::transaction(function () use ($cartItems, $userId, $fullAddress, $shipping, $request) {
                $subtotal = $cartItems->sum(fn($item) => $item->quantity * $item->price_at_add);
                $grandTotal = $subtotal + $shipping->cost;
                $orderNumber = 'LOKA-' . time() . '-' . $userId;

                $newOrder = Order::create([
                    'user_id'          => $userId,
                    'address_id'       => $request->address_id,
                    'shipping_rate_id' => $request->shipping_rate_id,
                    'order_number'     => $orderNumber,
                    'shipping_cost'    => $shipping->cost,
                    'shipping_method'  => $shipping->name,
                    'total_price'      => $grandTotal,
                    'status'           => 'pending',
                    'shipping_address' => $fullAddress,
                    'payment_type'     => $request->payment_method,
                    'payment_method'   => $request->payment_method,
                    'notes'            => $request->notes,
                ]);

                foreach ($cartItems as $item) {
                    OrderItem::create([
                        'order_id'           => $newOrder->id,
                        'product_id'         => $item->product_id,
                        'product_variant_id' => $item->product_variant_id,
                        'quantity'           => $item->quantity,
                        'price'              => $item->price_at_add,
                        'subtotal'           => $item->quantity * $item->price_at_add,
                    ]);
                }

                $snapToken = null;
                if ($request->payment_method === 'midtrans') {
                    \Midtrans\Config::$serverKey = config('midtrans.server_key');
                    \Midtrans\Config::$isProduction = config('midtrans.is_production');
                    \Midtrans\Config::$isSanitized = true;
                    \Midtrans\Config::$is3ds = true;

                    $params = [
                        'transaction_details' => [
                            'order_id' => $orderNumber,
                            'gross_amount' => (int) $grandTotal,
                        ],
                        'customer_details' => [
                            'first_name' => Auth::user()->name,
                            'email' => Auth::user()->email,
                        ],
                    ];

                    $snapToken = \Midtrans\Snap::getSnapToken($params);
                    $newOrder->update(['snap_token' => $snapToken]);
                }

                Cart::where('user_id', $userId)->where('is_selected', true)->delete();

                return ['order' => $newOrder, 'snap_token' => $snapToken];
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'snap_token' => $result['snap_token'],
                    'order_id' => $result['order']->id
                ]);
            }

            return redirect()->route('orders.index')->with('success', 'Pesanan COD berhasil dibuat!');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    /**
     * FUNGSI: ACC Admin (Status: DIKEMAS)
     */
    public function confirmOrder(Order $order)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        if ($order->status !== 'paid') {
            return back()->with('error', 'Pesanan harus berstatus "Sudah Dibayar" sebelum bisa dikemas.');
        }

        try {
            DB::transaction(function () use ($order) {
                $order->update([
                    'status' => 'proccessing', 
                    'confirmed_at' => now()
                ]);

                $order->load('items.product');

                foreach ($order->items as $item) {
                    $variant = ProductVariant::find($item->product_variant_id);

                    if (!$variant) {
                        throw new \Exception("Varian produk {$item->product->name} tidak ditemukan.");
                    }

                    if ($variant->stock < $item->quantity) {
                        throw new \Exception("Stok {$item->product->name} tidak mencukupi untuk dikemas.");
                    }

                    $variant->decrement('stock', $item->quantity);

                    StockLog::create([
                        'product_variant_id' => $variant->id,
                        'user_id'            => auth()->id(),
                        'quantity'           => $item->quantity,
                        'stock_after'        => $variant->stock,
                        'type'               => 'keluar',
                        'note'               => "Pesanan #{$order->order_number} sedang diproses (Dikemas oleh Admin)",
                    ]);
                }
            });

            return back()->with('success', 'Pesanan berhasil diproses dan sedang dikemas.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $user = Auth::user();
        if (Auth::user()->role === 'kurir' && $order->kurir_id !== Auth::id()) {
        abort(403, 'Ini bukan tugas pengiriman Anda.');
        }
        if ($user->role === 'customer' && $order->user_id !== $user->id) abort(403);
        if ($user->role === 'kurir' && $order->kurir_id !== $user->id) abort(403);
        
        $order->load(['items.product', 'items.variant', 'kurir', 'customer', 'review']);
        $order->load(['customer', 'items.product', 'kurir', 'review']); 
        
        return view('orders.show', compact('order'));
    }

    public function assignCourier(Request $request, Order $order)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $request->validate(['kurir_id' => 'required|exists:users,id']);
        $order->update([
            'kurir_id'   => $request->kurir_id,
            'status'     => 'confirmed', 
        ]);
        return back()->with('success', 'Kurir ditugaskan!');
    }

    public function courierPickup(Order $order)
    {
        if (Auth::id() !== (int)$order->kurir_id) return back()->with('error', 'Akses ditolak.');
        $order->update(['status' => 'shipping', 'shipped_at' => now()]);
        return back()->with('success', 'Pesanan sedang dalam pengantaran.');
    }

   public function courierDeliver(Request $request, Order $order)
    {
        if (Auth::id() !== (int)$order->kurir_id) {
            return back()->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'proof_of_delivery' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'receiver_name'     => 'required|string|max:255',
        ]);

        try {
            if ($request->hasFile('proof_of_delivery')) {
                $path = $request->file('proof_of_delivery')->store('delivery_proofs', 'public');

                $order->update([
                    'status'            => 'completed', 
                    'delivered_at'      => now(),
                    'proof_of_delivery' => $path, 
                    'receiver_name'     => $request->receiver_name,
                ]);

                return back()->with('success', 'Pesanan telah berhasil dikirim.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }

        return back()->with('error', 'File gambar tidak ditemukan.');
    } // <--- PASTIKAN ADA PENUTUP INI

    public function confirmReceived(Request $request, Order $order)
    {
        // 1. Keamanan: Hanya pemilik pesanan yang bisa konfirmasi
        if (Auth::id() !== $order->user_id) abort(403);

        // 2. Validasi Input
        $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'review'   => 'required|string|max:1000',
            'photos'   => 'nullable|array|max:5', 
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            DB::transaction(function () use ($request, $order) {
                // 3. Proses Upload Foto (jika ada)
                $photoPaths = [];
                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $photo) {
                        $path = $photo->store('reviews', 'public');
                        $photoPaths[] = $path;
                    }
                }

                // 4. Update Status Order
                $order->update([
                    'user_confirmed_at' => now(),
                    'status' => 'completed',
                ]);

                // 5. Buat Review untuk SETIAP item
                foreach ($order->items as $item) {
                    Review::create([
                        'product_id' => $item->product_id,
                        'user_id'    => Auth::id(),
                        'rating'     => $request->rating,
                        'comment'    => $request->review,
                        'photos'     => $photoPaths,
                        'approved'   => true,
                    ]);
                }
            });

            return back()->with('success', 'Terima kasih! Ulasan dan foto Anda telah berhasil disimpan.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim ulasan: ' . $e->getMessage());
        }
    } 
    public function print(Order $order)
    {
        $order->load(['items.product', 'items.variant', 'customer']);
        $pdf = Pdf::loadView('orders.invoice', compact('order'));
        return $pdf->download('Invoice-' . $order->order_number . '.pdf');
    }

    public function recheckout(Order $order)
    {
        if (Auth::id() !== $order->user_id) abort(403);

        try {
            DB::transaction(function () use ($order) {
                Cart::where('user_id', Auth::id())->delete();

                foreach ($order->items as $item) {
                    Cart::create([
                        'user_id'            => Auth::id(),
                        'product_id'         => $item->product_id,
                        'product_variant_id' => $item->product_variant_id,
                        'quantity'           => $item->quantity,
                        'price_at_add'       => $item->price, 
                        'is_selected'        => true,
                    ]);
                }
            });

            return redirect()->route('checkout.index')->with('info', 'Silahkan selesaikan pembayaran Anda.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses ulang checkout: ' . $e->getMessage());
        }
    }

    public function financialReport()
{
    // Ambil semua data order untuk tabel detail
    $orders = Order::with('user')->latest()->paginate(10);

    // Hitung ringkasan berdasarkan status (sesuai gambar)
    $totalRevenue = Order::where('status', 'completed')->sum('total_price');
    $countSelesai = Order::where('status', 'completed')->count();
    
    // Menghitung status yang sedang berjalan (Paid, Processing, Shipping, dll)
    $countProses  = Order::whereIn('status', ['paid', 'proccessing', 'confirmed', 'shipping'])->count();
    
    $countBatal   = Order::where('status', 'cancelled')->count();

    return view('orders.financial', compact(
        'orders', 
        'totalRevenue', 
        'countSelesai', 
        'countProses', 
        'countBatal'
    ));
}

    public function downloadPDF(Request $request)
    {
        $orders = Order::with('user')
            ->whereIn('status', ['completed', 'paid', 'shipping'])
            ->latest()
            ->get();

        $totalRevenue = Order::where('status', 'completed')->sum('total_price');
        
        $data = [
            'title' => 'LAPORAN KEUANGAN PENJUALAN',
            'date' => now()->format('d/m/Y H:i'),
            'orders' => $orders,
            'totalRevenue' => $totalRevenue
        ];

        // Menggunakan view khusus PDF agar rapi
        $pdf = Pdf::loadView('orders.financial_pdf', $data);
        
        // Set kertas A4
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Keuangan-' . now()->format('Y-m-d') . '.pdf');
    }

    public function downloadAllPDF(Request $request)
    {
        // 1. Keamanan: Hanya Admin
        if (Auth::user()->role !== 'admin') abort(403);

        // 2. Query data dengan relasi lengkap agar detail barang muncul
        $query = Order::with(['customer', 'items.product', 'items.variant']);

        // 3. Filter berdasarkan status (misal: proccessing / dikemas)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->get();
        
        // 4. Custom judul berdasarkan status
        $statusText = $request->status == 'proccessing' ? 'DAFTAR KEMAS BARANG' : 'REKAP PESANAN';

        $data = [
            'title' => $statusText,
            'date' => now()->format('d/m/Y H:i'),
            'orders' => $orders
        ];

        // 5. Load view khusus untuk rekap (Akan kita buat di langkah selanjutnya)
        $pdf = Pdf::loadView('orders.index_pdf', $data);
        
        // 6. Langsung download
        return $pdf->download('Rekap-' . ($request->status ?? 'Orders') . '-' . time() . '.pdf');
    }
} 