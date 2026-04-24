<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-lg border">
                
                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nama Produk</label>
                        <input type="text" name="nama_produk" value="{{ $product->nama_produk }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Kategori</label>
                        <select name="kategori" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                            <option value="Laptop" {{ $product->kategori == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                            <option value="Komponen" {{ $product->kategori == 'Komponen' ? 'selected' : '' }}>Komponen</option>
                            <option value="Aksesoris" {{ $product->kategori == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                            <option value="Monitor" {{ $product->kategori == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Harga (Rp)</label>
                        <input type="number" name="harga" value="{{ $product->harga }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required>
                    </div>

                    <div style="margin-bottom: 30px;">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Stok</label>
                        <input type="number" name="stok" value="{{ $product->stok }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" style="background-color: #2563eb; color: white; padding: 12px 25px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
                            🔄 UPDATE DATA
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