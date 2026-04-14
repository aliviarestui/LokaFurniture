<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Menampilkan halaman wishlist user
     */
    public function index()
    {
        // PERBAIKAN: Menambahkan eager loading 'product.variants' dan 'product.images'
        // agar harga dan gambar muncul dengan benar.
        $wishlists = Wishlist::with([
                'product.images', 
                'product.category', 
                'product.variants' 
            ])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('wishlists.index', compact('wishlists'));
    }

    /**
     * Tambah atau hapus produk dari wishlist (Toggle)
     */
    public function toggle($productId)
{
    if (!Auth::check()) {
        return response()->json(['message' => 'Silakan login terlebih dahulu'], 401);
    }

    $userId = Auth::id();
    $wishlist = Wishlist::where('user_id', $userId)
                        ->where('product_id', $productId)
                        ->first();

    if ($wishlist) {
        $wishlist->delete();
        $status = 'removed';
        $message = 'Produk dihapus dari wishlist'; // Tambahkan pesan
    } else {
        Wishlist::create([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);
        $status = 'added';
        $message = 'Produk ditambahkan ke wishlist'; // Tambahkan pesan
    }

    if (request()->ajax()) {
        // Kirim message ke frontend
        return response()->json([
            'status' => $status,
            'message' => $message 
        ]);
    }

    return back()->with('success', $message);
}
}