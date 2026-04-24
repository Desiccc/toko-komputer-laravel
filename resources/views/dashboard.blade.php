<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Toko Komputer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <h3 class="text-lg font-bold text-gray-700">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-600 mt-2">Sistem Manajemen Stok Toko Komputer siap digunakan. Silakan kelola data barang melalui menu "Barang".</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <h3 class="text-lg font-bold text-gray-700">Aksi Cepat</h3>
                    <div class="mt-4">
                        <a href="{{ route('products.index') }}" style="background-color: #1e293b; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; font-size: 14px;">
                            Lihat Semua Stok Barang →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>