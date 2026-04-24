<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Stok Barang Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-lg border">
                
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nama Produk</label>
                        <input type="text" name="nama_produk" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" placeholder="Contoh: Laptop ASUS ROG" required>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Kategori</label>
                        <select name="kategori" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                            <option value="Laptop">Laptop</option>
                            <option value="Komponen">Komponen (RAM/SSD)</option>
                            <option value="Aksesoris">Aksesoris (Mouse/Keyboard)</option>
                            <option value="Monitor">Monitor</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Harga (Rp)</label>
                        <input type="number" name="harga" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" placeholder="15000000" required>
                    </div>

                    <div style="margin-bottom: 30px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Stok Awal</label>
                        <input type="number" name="stok" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" placeholder="10" required>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" style="background-color: #059669; color: white; padding: 12px 25px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
                            💾 SIMPAN BARANG
                        </button>
                        <a href="{{ route('products.index') }}" style="background-color: #6b7280; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: bold;">
                            BATAL
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>