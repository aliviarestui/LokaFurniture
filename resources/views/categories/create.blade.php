<x-app-layout>
    <style>
        body, #app, main { background-color: #FAF7F2 !important; }
        .min-h-screen { background-color: #FAF7F2 !important; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <div class="max-w-4xl mx-auto p-4 sm:p-6 lg:p-8 min-h-screen">
        
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 text-sm text-[#8c6a4a] dark:text-[#c9b59b] mb-1">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah Baru</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#2c1a0e] dark:text-[#faf7f2]">
                    Create <span class="text-[#f59e0b]">Category</span>
                </h1>
                <p class="text-sm text-[#8c6a4a] dark:text-[#c9b59b] mt-1">Tambahkan kategori baru untuk produk Anda</p>
            </div>
            <a href="{{ route('categories.index') }}" 
               class="inline-flex items-center gap-2 bg-[#8c6a4a] hover:bg-[#6b4c31] text-white px-5 py-2.5 rounded-xl transition duration-200 text-sm font-medium shadow-md">
                <i class="fas fa-arrow-left text-xs"></i> Kembali
            </a>
        </div>

        {{-- Form Card --}}
        <div class="bg-white dark:bg-[#2c1a0e] rounded-2xl shadow-lg border border-[#e0d3c2] dark:border-[#4a321f] overflow-hidden">
            <div class="p-6 sm:p-8">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <label class="block mb-2 text-sm font-semibold text-[#2c1a0e] dark:text-[#faf7f2]">
                            <i class="fas fa-tag mr-2 text-[#f59e0b]"></i>
                            Nama Kategori
                        </label>
                        <input type="text"
                               name="name"
                               placeholder="Contoh: Kursi, Meja, Lemari, Sofa..."
                               class="w-full px-4 py-3 border-2 border-[#e0d3c2] dark:border-[#4a321f] rounded-xl focus:ring-2 focus:ring-[#f59e0b] focus:border-[#f59e0b] outline-none transition bg-white dark:bg-[#3d2514] text-[#2c1a0e] dark:text-white @error('name') border-red-500 @enderror"
                               value="{{ old('name') }}">

                        @error('name')
                            <div class="text-red-500 text-xs mt-2 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" 
                                class="bg-gradient-to-r from-[#f59e0b] to-[#d97706] hover:from-[#d97706] hover:to-[#b45309] text-white px-8 py-3 rounded-xl font-bold shadow-md transition-all duration-200 text-sm uppercase tracking-wider flex items-center gap-2">
                            <i class="fas fa-save"></i> Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        </script>
    @endif

    @if($errors->any())
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ $errors->first() }}',
                confirmButtonColor: '#f59e0b'
            });
        </script>
    @endif
</x-app-layout>