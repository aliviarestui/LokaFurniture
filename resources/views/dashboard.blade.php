<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Admin Dashboard - LokaPustaka
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Welcome Card --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">
                    Halo, {{ Auth::user()->name }} 👋
                </h3>
                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    Siap mengelola koleksi buku hari ini?
                </p>
            </div>

            {{-- Menu Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- Kategori --}}
                <div class="bg-indigo-600 text-white p-6 rounded-2xl shadow-md">
                    <h4 class="text-lg font-bold mb-2">Kategori</h4>
                    <p class="text-sm mb-4">Kelola kategori buku</p>
                    <a href="{{ route('categories.index') }}"
                       class="inline-block bg-white text-indigo-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100">
                        Manajemen →
                    </a>
                </div>

                {{-- Buku --}}
                <div class="bg-fuchsia-600 text-white p-6 rounded-2xl shadow-md">
                    <h4 class="text-lg font-bold mb-2">Buku</h4>
                    <p class="text-sm mb-4">Kelola katalog buku</p>
                    <a href="{{ route('books.index') }}"
                       class="inline-block bg-white text-fuchsia-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100">
                        Kelola →
                    </a>
                </div>

                {{-- Diskon --}}
                <div class="bg-orange-500 text-white p-6 rounded-2xl shadow-md">
                    <h4 class="text-lg font-bold mb-2">Diskon</h4>
                    <p class="text-sm mb-4">Atur promo & diskon</p>
                    <a href="{{ route('discounts.index') }}"
                       class="inline-block bg-white text-orange-500 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100">
                        Atur →
                    </a>
                </div>

            </div>

            {{-- Quick Actions --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                    Aksi Cepat
                </h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                    <a href="{{ route('books.create') }}"
                       class="bg-gray-100 dark:bg-gray-700 p-4 rounded-xl text-center hover:bg-indigo-500 hover:text-white transition">
                        ➕ Tambah Buku
                    </a>

                    <a href="{{ route('categories.create') }}"
                       class="bg-gray-100 dark:bg-gray-700 p-4 rounded-xl text-center hover:bg-fuchsia-500 hover:text-white transition">
                        📁 Tambah Kategori
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="bg-gray-100 dark:bg-gray-700 p-4 rounded-xl text-center hover:bg-gray-800 hover:text-white transition">
                        ⚙️ Profil
                    </a>

                    <a href="/" target="_blank"
                       class="bg-gray-100 dark:bg-gray-700 p-4 rounded-xl text-center hover:bg-blue-500 hover:text-white transition">
                        🌐 Lihat Toko
                    </a>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>