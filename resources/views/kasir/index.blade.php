<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('🛒 Kasir Penjualan Toko Komputer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                
                <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; height: fit-content;">
                    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;">Input Penjualan</h3>
                    
                    @if(session('error'))
                        <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px;">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('kasir.store') }}" method="POST">
                        @csrf
                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Pilih Barang</label>
                            <select name="product_id" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px;" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama_produk }} (Stok: {{ $p->stok }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Jumlah Beli</label>
                            <input type="number" name="jumlah_beli" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px;" min="1" placeholder="0" required>
                        </div>

                        <button type="submit" style="width: 100%; background: #0f172a; color: #fbbf24; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; border: none; font-size: 14px;">
                            PROSES TRANSAKSI
                        </button>
                    </form>
                </div>

                <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;">
                    <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;">Riwayat Penjualan Hari Ini</h3>
                    
                    @if(session('success'))
                        <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                                <th style="padding: 12px; text-align: left; font-size: 13px;">Waktu</th>
                                <th style="padding: 12px; text-align: left; font-size: 13px;">Barang</th>
                                <th style="padding: 12px; text-align: center; font-size: 13px;">Qty</th>
                                <th style="padding: 12px; text-align: right; font-size: 13px;">Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $t)
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="padding: 12px; font-size: 13px; color: #64748b;">{{ $t->created_at->format('H:i') }}</td>
                                    <td style="padding: 12px; font-size: 13px; font-weight: 600;">{{ $t->product->nama_produk }}</td>
                                    <td style="padding: 12px; font-size: 13px; text-align: center;">{{ $t->jumlah_beli }}</td>
                                    <td style="padding: 12px; font-size: 13px; text-align: right; font-weight: bold; color: #15803d;">
                                        Rp {{ number_format($t->total_bayar, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding: 30px; text-align: center; color: #94a3b8; font-style: italic;">Belum ada transaksi hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>