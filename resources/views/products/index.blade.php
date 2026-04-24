<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Stok Toko Komputer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-xl border-2 border-gray-200">
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 3px solid #f3f4f6;">
                    <h3 style="font-size: 24px; font-weight: bold; color: #334155;">📦 Daftar Stok Barang</h3>
                    
                    <a href="{{ route('products.create') }}" 
                       style="background-color: #0f172a; 
                              color: #fbbf24; 
                              padding: 15px 25px; 
                              border-radius: 10px; 
                              font-size: 16px; 
                              font-weight: 900; 
                              text-decoration: none; 
                              display: inline-block; 
                              box-shadow: 0 4px 6px rgba(0,0,0,0.3);
                              border: 2px solid #fbbf24;">
                       + KLIK DISINI: TAMBAH BARANG BARU
                    </a>
                </div>

                @if(session('success'))
                    <div style="background-color: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #22c55e;">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table style="width: 100%; border-collapse: collapse; background-color: white;">
                        <thead>
                            <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                                <th style="padding: 15px; text-align: left; border: 1px solid #e2e8f0;">Nama Produk</th>
                                <th style="padding: 15px; text-align: left; border: 1px solid #e2e8f0;">Kategori</th>
                                <th style="padding: 15px; text-align: left; border: 1px solid #e2e8f0;">Harga</th>
                                <th style="padding: 15px; text-align: center; border: 1px solid #e2e8f0;">Stok</th>
                                <th style="padding: 15px; text-align: center; border: 1px solid #e2e8f0;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $p)
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="padding: 15px; border: 1px solid #e2e8f0; font-weight: bold;">{{ $p->nama_produk }}</td>
                                    <td style="padding: 15px; border: 1px solid #e2e8f0;">{{ $p->kategori }}</td>
                                    <td style="padding: 15px; border: 1px solid #e2e8f0;">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                    <td style="padding: 15px; border: 1px solid #e2e8f0; text-align: center;">
                                        <span style="background-color: {{ $p->stok < 5 ? '#ef4444' : '#22c55e' }}; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px;">
                                            {{ $p->stok }} Unit
                                        </span>
                                    </td>
                                    <td style="padding: 15px; border: 1px solid #e2e8f0; text-align: center;">
    <div style="display: flex; justify-content: center; gap: 10px;">
        <a href="{{ route('products.edit', $p->id) }}" 
           style="color: #2563eb; font-weight: bold; text-decoration: none; border: 1px solid #2563eb; padding: 5px 10px; border-radius: 5px; font-size: 12px;">
            EDIT
        </a>

        <form action="{{ route('products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" style="color: #dc2626; font-weight: bold; cursor: pointer; background: none; border: 1px solid #dc2626; padding: 5px 10px; border-radius: 5px; font-size: 12px;">
                HAPUS
            </button>
        </form>
    </div>
</td>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 40px; text-align: center; color: #94a3b8; font-style: italic;">
                                        Belum ada data. Silakan gunakan tombol hitam di atas untuk menambah barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>