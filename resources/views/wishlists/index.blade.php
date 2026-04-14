<x-app-layout>
    <div class="max-w-7xl mx-auto p-6 lg:p-10 min-h-screen" x-data="{ selectedProduct: null }">
        
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div>
                <h1 class="text-4xl font-black tracking-tight" style="color: var(--text-primary);">
                    Wishlist <span style="color: var(--primary-500);">Saya</span>
                </h1>
                <p class="font-medium mt-1" style="color: var(--text-tertiary);">Pilih warna favorit Anda sebelum masuk ke keranjang.</p>
            </div>
            {{-- Tombol Lanjut Belanja --}}
            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-sm"
               style="background: var(--bg-elevated); border: 1px solid var(--border-light); color: var(--text-secondary);"
               onmouseover="this.style.background='var(--brown-100)'" 
               onmouseout="this.style.background='var(--bg-elevated)'">
                <i class="fas fa-shopping-bag" style="color: var(--primary-500);"></i>
                Lanjut Belanja
            </a>
        </div>

       @if($wishlists->isEmpty())
            {{-- Bagian Kosong --}}
            <div class="rounded-[3rem] p-16 text-center shadow-2xl" 
                 style="background: var(--bg-elevated); border: 1px solid var(--border-light);">
                <div class="w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6"
                     style="background: var(--bg-secondary);">
                    <i class="fas fa-heart text-4xl" style="color: var(--primary-500);"></i>
                </div>
                <h2 class="text-2xl font-black mb-2" style="color: var(--text-primary);">Wishlist Kosong</h2>
                <a href="{{ route('products.index') }}" 
                   class="inline-block mt-4 px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg"
                   style="background: var(--primary-500); color: white;"
                   onmouseover="this.style.background='var(--primary-600)'"
                   onmouseout="this.style.background='var(--primary-500)'">
                   Jelajahi Produk
                </a>
            </div>
        @else
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($wishlists as $item)
                    <div class="group rounded-[2.5rem] overflow-hidden transition-all duration-500 relative flex flex-col"
                         style="background: var(--bg-elevated); border: 1px solid var(--border-light); box-shadow: var(--shadow-sm);"
                         onmouseover="this.style.boxShadow='var(--shadow-xl)'"
                         onmouseout="this.style.boxShadow='var(--shadow-sm)'">
                        
                        {{-- Remove from Wishlist --}}
                        <form action="{{ route('wishlist.toggle', $item->product->id) }}" method="POST" class="absolute top-4 right-4 z-10">
                            @csrf
                            <button type="submit" 
                                    class="w-10 h-10 rounded-xl flex items-center justify-center transition-all"
                                    style="background: var(--bg-elevated); color: #ef4444; box-shadow: var(--shadow-sm);"
                                    onmouseover="this.style.background='#ef4444'; this.style.color='white';"
                                    onmouseout="this.style.background='var(--bg-elevated)'; this.style.color='#ef4444';">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </form>

                        {{-- Image --}}
                        <div class="block overflow-hidden aspect-square">
                            <img src="{{ asset('storage/' . ($item->product->images->first()->image ?? 'default.jpg')) }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>

                        <div class="p-6 flex flex-col flex-grow">
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] mb-2 block" style="color: var(--primary-600);">
                                {{ $item->product->category->name ?? 'Furniture' }}
                            </span>
                            <h3 class="text-lg font-black mb-1 line-clamp-1" style="color: var(--text-primary);">{{ $item->product->name }}</h3>
                            <p class="text-xs font-bold mb-4" style="color: var(--text-tertiary);">Rp {{ number_format($item->product->base_price, 0, ',', '.') }}</p>

                            {{-- Button Triggers Modal --}}
                            <div class="mt-auto pt-4" style="border-top: 1px solid var(--border-light);">
                                <button @click="selectedProduct = {{ $item->product->id }}" 
                                        class="w-full py-3 rounded-xl font-black text-[10px] uppercase tracking-widest transition-all shadow-md flex items-center justify-center gap-2"
                                        style="background: var(--text-primary); color: var(--bg-primary);"
                                        onmouseover="this.style.background='var(--primary-500)'; this.style.color='white';"
                                        onmouseout="this.style.background='var(--text-primary)'; this.style.color='var(--bg-primary)';">
                                    <i class="fas fa-shopping-cart"></i> Pilih Warna
                                </button>
                            </div>
                        </div>

                        {{-- MODAL PILIH WARNA --}}
                        <div x-show="selectedProduct === {{ $item->product->id }}" 
                             class="fixed inset-0 z-[100] flex items-center justify-center p-4"
                             style="background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);"
                             x-transition x-cloak>
                            
                            <div @click.away="selectedProduct = null" 
                                 class="rounded-[2.5rem] p-8 max-w-sm w-full shadow-2xl"
                                 style="background: var(--bg-elevated); border: 1px solid var(--border-light);">
                                <div class="text-center mb-6">
                                    <h3 class="text-xl font-black italic uppercase" style="color: var(--text-primary);">
                                        Pilih <span style="color: var(--primary-500);">Warna</span>
                                    </h3>
                                    <p class="text-[10px] font-bold mt-1" style="color: var(--text-tertiary);">{{ $item->product->name }}</p>
                                </div>

                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                    <input type="hidden" name="quantity" value="1">

                                    <div class="space-y-3 mb-8">
                                        @foreach($item->product->variants as $variant)
                                            <label class="relative block">
                                                <input type="radio" name="product_variant_id" value="{{ $variant->id }}" class="peer sr-only" required>
                                                <div class="p-4 rounded-2xl cursor-pointer transition-all flex justify-between items-center"
                                                     style="border: 2px solid var(--border-light);"
                                                     onmouseover="this.style.background='var(--brown-50)'"
                                                     onmouseout="this.style.background=''">
                                                    <div>
                                                        <span class="block text-xs font-black uppercase" style="color: var(--text-primary);">{{ $variant->color }}</span>
                                                        <span class="block text-[9px]" style="color: var(--text-tertiary);">Stok: {{ $variant->stock }}</span>
                                                    </div>
                                                    <span class="text-xs font-black italic" style="color: var(--text-secondary);">
                                                        Rp {{ number_format($variant->price > 0 ? $variant->price : $item->product->base_price, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>

                                    <div class="flex gap-3">
                                        <button type="button" @click="selectedProduct = null" 
                                                class="flex-1 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest"
                                                style="background: var(--bg-secondary); color: var(--text-tertiary);">
                                            Batal
                                        </button>
                                        <button type="submit" 
                                                class="flex-[2] py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg transition-all"
                                                style="background: var(--text-primary); color: var(--bg-primary);"
                                                onmouseover="this.style.background='var(--primary-500)'; this.style.color='white';"
                                                onmouseout="this.style.background='var(--text-primary)'; this.style.color='var(--bg-primary)';">
                                            Tambah ke Cart
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        [x-cloak] { display: none !important; }

        /* Peer-checked styling untuk radio button variant */
        input[type="radio"].peer:checked + div {
            border-color: var(--primary-500) !important;
            background: var(--primary-50) !important;
        }
    </style>
</x-app-layout>