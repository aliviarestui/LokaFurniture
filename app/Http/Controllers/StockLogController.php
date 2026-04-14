<?php

namespace App\Http\Controllers;

use App\Models\StockLog;
use App\Models\ProductVariant;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class StockLogController extends Controller
{
    /**
     * Menampilkan halaman riwayat stok dengan Filter (Search & Date)
     */
    public function index(Request $request)
    {
        // Query dasar
        $query = StockLog::with(['variant.product.category', 'user']);

        // 2. Filter Search Nama Produk
        if ($request->filled('search')) {
            $query->whereHas('variant.product', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // 3. Filter Kategori
        if ($request->filled('category_id')) {
            $query->whereHas('variant.product', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // 4. Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->latest()->paginate(15)->withQueryString();
        
        // 5. AMBIL DATA KATEGORI (Ini yang menyebabkan error tadi)
        $categories = Category::all();

        // 6. KIRIM KE VIEW
        return view('stock-logs.index', compact('logs', 'categories'));
    }

    /**
     * Update stok cepat via AJAX
     */
    public function quickUpdate(Request $request)
    {
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'adjustment' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();

            // Gunakan lockForUpdate() agar stok tidak bentrok jika 2 orang update bersamaan
            $variant = ProductVariant::lockForUpdate()->findOrFail($request->product_variant_id);
            $adjustment = (int)$request->adjustment;
            $newStock = $variant->stock + $adjustment;

            if ($newStock < 0) {
                // PENTING: Harus di-rollback sebelum return response
                DB::rollBack(); 
                return response()->json([
                    'success' => false, 
                    'message' => 'Stok tidak mencukupi! Sisa stok saat ini: ' . $variant->stock
                ], 400);
            }

            // Update stok
            $variant->update(['stock' => $newStock]);

            // Catat Log
            StockLog::create([
                'product_variant_id' => $variant->id,
                'user_id'            => Auth::id(),
                'quantity'           => abs($adjustment),
                'stock_after'        => $newStock,
                'type'               => $adjustment > 0 ? 'masuk' : 'keluar',
                'note'               => 'Update cepat via Dashboard Index',
            ]);

            DB::commit();

            return response()->json([
                'success'   => true,
                'new_stock' => $newStock,
                'message'   => 'Stok berhasil diperbarui!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Gagal Update Stok: " . $e->getMessage());
            return response()->json([
                'success' => false, 
                'message' => 'Terjadi kesalahan: ' . $e->getMessage() // Munculkan error sementara untuk debug
            ], 500);
        }
    }

    /**
     * Cetak PDF sesuai Filter yang sedang aktif
     */
    public function downloadPDF(Request $request)
    {
        $query = StockLog::with(['variant.product', 'user']);

        // Terapkan filter yang sama dengan fungsi index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('variant.product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->latest()->get();

        $data = [
            'title'      => 'Laporan Riwayat Stok Barang',
            'date'       => date('d/m/Y'),
            'logs'       => $logs,
            'filters'    => [
                'start' => $request->start_date ?? '-',
                'end'   => $request->end_date ?? '-',
            ]
        ];

        $pdf = Pdf::loadView('stock-logs.pdf', $data);
        
       return $pdf->download('laporan-stok-'.time().'.pdf');
    }

    public function destroy($id)
    {
        try {
            StockLog::findOrFail($id)->delete();
            return back()->with('success', 'Catatan log berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus log.');
        }
    }
}