<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $greeting = $this->getGreeting();

        // --- 1. LOGIKA ADMIN ---
        if ($user->role === 'admin') {
            // Data Grafik Pendapatan (6 Bulan Terakhir)
            $revenueMonthly = [];
            $monthLabels = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $monthLabels[] = $month->format('M');
                $revenueMonthly[] = (int) Order::where('status', 'completed')
                    ->whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->sum('total_price');
            }

            // Ambil data performa kurir (TARO DI SINI)
            $courierStats = User::where('role', 'kurir')
                ->withCount(['orders as completed_orders_count' => function ($query) {
                    $query->where('status', 'completed');
                }])
                ->orderBy('completed_orders_count', 'desc')
                ->get();

            // SEMUA DATA DIKIRIM DALAM SATU RETURN
            return view('dashboard.admin', [
                'greeting'        => $greeting,
                'userName'        => $user->name,
                
                // Statistik Utama
                'totalUsers'      => User::where('role', 'user')->count(),
                'totalProducts'   => Product::count(),
                'totalCategories' => Category::count(),
                'totalOrders'     => Order::count(),
                'totalRevenue'    => Order::where('status', 'completed')->sum('total_price'),

                // Notifikasi Alert
                'lowStockCount'   => Product::whereHas('variants', function($q) {
                                        $q->where('stock', '<', 5);
                                    })->count(),
                                    
                'needsCourier'    => Order::where('status', 'confirmed')
                                        ->whereNull('kurir_id')
                                        ->count(),

                // Data untuk Tabel & Log
                'recentOrders'    => Order::with(['customer', 'kurir'])
                                        ->latest()
                                        ->take(10)
                                        ->get(),
                                        
                'stockLogs'       => StockLog::with(['variant.product', 'user'])
                                        ->latest()
                                        ->take(6)
                                        ->get(),

                // Data Grafik & Performa Kurir
                'revenueMonthly'  => $revenueMonthly,
                'monthLabels'     => $monthLabels,
                'courierStats'    => $courierStats, // <-- Tambahkan ini di sini
            ]);
        }

       // --- 2. LOGIKA KURIR ---
        if ($user->role === 'kurir') {
            $activeStatus = ['confirmed', 'dispatching', 'shipping', 'on_delivery'];
            
            // Ambil semua orderan yang pernah diselesaikan kurir ini
            $allDoneOrders = Order::where('kurir_id', $user->id)
                                ->where('status', 'completed');

            // Hitung total ongkir dan komisi (Contoh komisi: 10% dari ongkir)
            $totalOngkir = $allDoneOrders->sum('shipping_cost'); // Pastikan ada kolom shipping_cost di tabel orders
            $totalKomisi = $totalOngkir * 0.1; // Sesuaikan persentase komisimu

            return view('dashboard.courier', [
                'greeting'     => $greeting,
                'userName'     => $user->name,
                'active_tasks' => Order::where('kurir_id', $user->id)->whereIn('status', $activeStatus)->count(), 
                'my_tasks'     => Order::where('kurir_id', $user->id)->whereIn('status', $activeStatus)->with('customer')->latest()->take(5)->get(),
                'done_today'   => Order::where('kurir_id', $user->id)
                                        ->where('status', 'completed')
                                        ->whereDate('delivered_at', Carbon::today())
                                        ->count(),
                // Tambahkan variabel baru ini:
                'total_earnings' => $totalKomisi, 
                'total_shipping' => $totalOngkir,
                'total_completed'=> $allDoneOrders->count(),
            ]);
        }
        
        // --- 3. LOGIKA CUSTOMER ---
        if ($user->role === 'user' || $user->role === 'customer') {
            return view('dashboard.customer', [
                'greeting'       => $greeting,
                'userName'       => $user->name,
                'myOrdersCount'  => Order::where('user_id', $user->id)->count(), 
                'shippingOrders' => Order::where('user_id', $user->id)->where('status', 'shipping')->get(),
                'categories'     => Category::all(),
                'latestOrders'   => Order::where('user_id', $user->id)->latest()->take(5)->get(),
            ]);
        }

        return redirect('/');
    }

    /**
     * Logika Greeting Berdasarkan Waktu Real-time
     */
    private function getGreeting()
    {
        $hour = Carbon::now('Asia/Jakarta')->format('H');
        
        if ($hour >= 5 && $hour < 11) {
            return 'Selamat Pagi';
        } elseif ($hour >= 11 && $hour < 15) {
            return 'Selamat Siang';
        } elseif ($hour >= 15 && $hour < 18) {
            return 'Selamat Sore';
        } else {
            return 'Selamat Malam';
        }
    }
}