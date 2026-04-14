<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\StockLog;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk (Hybrid: Admin & Customer)
     */
    public function index(Request $request)
{
    // 1. Ambil kategori untuk dropdown filter
    $categories = \App\Models\Category::all(); 

    // 2. Query dasar + Hitung Rata-rata Rating & Jumlah Ulasan
    $query = Product::with(['category', 'images', 'variants'])
        ->withAvg(['reviews as reviews_avg_rating' => function($q) {
            $q->where('approved', true);
        }], 'rating')
        ->withCount(['reviews as reviews_count' => function($q) {
            $q->where('approved', true);
        }]);

    // 3. Filter Search & Kategori
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    // 4. LOGIKA UTAMA: Urutkan rating tertinggi paling atas
    $query->orderByDesc('reviews_avg_rating'); 

    // 5. Eksekusi Pagination (Mode Admin vs Customer)
    if (auth()->check() && auth()->user()->role === 'admin') {
        $products = $query->paginate(10);
    } else {
        $products = $query->where('status', 'active')->paginate(12);
    }

    // 6. Logika Wishlist & Stok
    $wishlistProductIds = auth()->check() ? auth()->user()->wishlists->pluck('product_id')->toArray() : [];
    
    $products->getCollection()->transform(function ($product) use ($wishlistProductIds) {
        $product->total_stock = $product->variants->sum('stock');
        $product->in_wishlist = in_array($product->id, $wishlistProductIds);
        return $product;
    });

    return view('products.index', compact('products', 'categories'));
}

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validasi menggunakan method helper agar konsisten
        $this->validateProduct($request);

        // Cegah Duplikasi Warna Input
        $inputColors = collect($request->variants)->pluck('color')->map(fn($c) => strtolower(trim($c)));
        if ($inputColors->duplicates()->isNotEmpty()) {
            return back()->withErrors(['variants' => 'Tidak boleh ada warna varian yang sama.'])->withInput();
        }

        try {
            DB::beginTransaction();

            $price = preg_replace('/[^0-9]/', '', $request->base_price);
            
            $product = Product::create([
                'name'        => $request->name,
                'slug'        => Str::slug($request->name),
                'category_id' => $request->category_id,
                'description' => $request->description,
                'base_price'  => $price,
                'weight'      => $request->weight ?? 0,
                'length'      => $request->length ?? 0,
                'width'       => $request->width ?? 0,
                'height'      => $request->height ?? 0,
                'status'      => $request->status,
                'material'    => $request->material,
            ]);

            // Simpan Varian & Gambar
            $this->saveVariantsWithImages($product, $request->variants, $request);

            DB::commit();
            return redirect()->route('products.index')->with('success', 'Produk dan varian berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit(Product $product)
    {
        $product->load(['variants.images', 'category']);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->validateProduct($request, $product->id);

        $inputColors = collect($request->variants)->pluck('color')->map(fn($c) => strtolower(trim($c)));
        if ($inputColors->duplicates()->isNotEmpty()) {
            return back()->withErrors(['variants' => 'Ada warna varian yang duplikat.'])->withInput();
        }

        try {
            DB::beginTransaction();

            $price = preg_replace('/[^0-9]/', '', $request->base_price);

            $product->update([
                'category_id' => $request->category_id,
                'name'        => $request->name,
                'slug'        => Str::slug($request->name),
                'description' => $request->description,
                'base_price'  => $price,
                'weight'      => $request->weight ?? 0,
                'length'      => $request->length ?? 0,
                'width'       => $request->width ?? 0,
                'height'      => $request->height ?? 0,
                'material'    => $request->material,
                'status'      => $request->status,
            ]);

            // Hapus varian & file fisik gambar lama sebelum replace baru
            foreach($product->variants as $oldVariant) {
                foreach($oldVariant->images as $oldImg) {
                    if (Storage::disk('public')->exists($oldImg->image)) {
                        Storage::disk('public')->delete($oldImg->image);
                    }
                }
                $oldVariant->delete();
            }

            // Simpan varian & gambar baru
            $this->saveVariantsWithImages($product, $request->variants, $request);

            DB::commit();
            return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * Helper untuk menyimpan varian sekaligus gambar per baris warna
     */
        private function saveVariantsWithImages($product, $variants, $request)
        {
            foreach ($variants as $index => $variantData) {
                // Generate SKU unik
                $prefixName  = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $product->name), 0, 3));
                $prefixColor = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $variantData['color']), 0, 3));
                $generatedSku = $prefixName . '-' . $prefixColor . '-' . strtoupper(Str::random(4));

                $variant = $product->variants()->create([
                    'color' => $variantData['color'],
                    'stock' => $variantData['stock'],
                    'sku'   => $generatedSku,
                ]);

                // ==========================================
                // TAMBAHKAN KODE INI UNTUK LOG STOK
                // ==========================================
                \App\Models\StockLog::create([
                    'product_variant_id' => $variant->id,
                    'user_id'            => auth()->id(),
                    'quantity'           => $variantData['stock'],
                    'stock_after'        => $variantData['stock'], // Simpan stok akhir
                    'type'               => 'masuk',
                    'note'               => 'Update data produk via Form Product',
                ]);
                // ==========================================

                // Cek jika ada upload gambar untuk index varian ini
                if ($request->hasFile("variants.$index.images")) {
                    foreach ($request->file("variants.$index.images") as $imgFile) {
                        $path = $imgFile->store('products', 'public');
                        $variant->images()->create([
                            'image' => $path,
                            'is_primary' => false 
                        ]);
                    }
                }
            }
        }

    /**
     * Standarisasi validasi input produk & varian
     */
    private function validateProduct(Request $request, $id = null)
    {
        return $request->validate([
            'category_id'         => 'required|exists:categories,id',
            'name'                => ['required', 'string', 'max:255', Rule::unique('products', 'name')->ignore($id)],
            'base_price'          => 'required', 
            'status'              => 'required|in:active,inactive',
            'variants'            => 'required|array|min:1',
            'variants.*.color'    => 'required|string|max:50',
            'variants.*.stock'    => 'required|integer|min:0',
            'variants.*.images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'name.unique' => 'Nama produk ini sudah digunakan.',
            'variants.required' => 'Minimal harus ada satu varian warna.',
            'variants.*.images.*.image' => 'File harus berupa gambar.',
            'variants.*.images.*.max' => 'Ukuran gambar maksimal adalah 2MB.',
        ]);
    }

    public function destroy(Product $product)
    {
        try {
            // Hapus semua file fisik dari storage sebelum record database hilang
            foreach ($product->variants as $variant) {
                foreach ($variant->images as $image) {
                    if (Storage::disk('public')->exists($image->image)) {
                        Storage::disk('public')->delete($image->image);
                    }
                }
            }
            
            $product->delete(); 
            return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }
    
    public function show(Product $product)
    {
        $product->load([
            'category', 
            'variants.images',
            'reviews' => function($query) {
                // Jika ingin tampilkan semua, hapus baris ->where di bawah ini
                $query->where('approved', true)->latest(); 
            },
            'reviews.user'
        ]);

        // Hitung rata-rata rating
        $avg = $product->reviews->avg('rating') ?? 0;

        return view('products.show', compact('product', 'avg'));
    }

    public function restock(Request $request, ProductVariant $variant)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        // Tambah stok
        $variant->increment('stock', $request->quantity);

        // Catat ke StockLog agar riwayatnya ada
        StockLog::create([
            'product_variant_id' => $variant->id,
            'user_id' => auth()->id(),
            'quantity' => $request->quantity,
            'stock_after' => $variant->stock,
            'type' => (string) 'masuk',
            'note' => 'Restock cepat dari Dashboard'
        ]);

        return redirect()->back()->with('success', 'Stok ' . $variant->product->name . ' berhasil ditambah!');
    }

    public function toggleStatus(Request $request, Product $product)
    {
        // Jika request membawa nilai status spesifik (active/inactive)
        if ($request->has('status')) {
            $product->status = $request->status;
        } else {
            // Fallback: Tukar status secara otomatis jika tidak ada input spesifik
            $product->status = ($product->status === 'active') ? 'inactive' : 'active';
        }
        
        $product->save();

        return back()->with('success', 'Status produk ' . $product->name . ' berhasil diperbarui!');
    }
}