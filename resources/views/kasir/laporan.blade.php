<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 Laporan Penjualan Toko Komputer
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div style="background: linear-gradient(to right, #0ea5e9, #2563eb); color: white; padding: 25px; border-radius: 15px; shadow: lg;">
                    <p style="font-size: 14px; opacity: 0.9;">Total Pendapatan</p>
                    <h3 style="font-size: 32px; font-weight: bold;">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</h3>
                </div>
                <div style="background: linear-gradient(to right, #8b5cf6, #7c3aed); color: white; padding: 25px; border-radius: 15px; shadow: lg;">
                    <p style="font-size: 14px; opacity: 0.9;">Item Terjual</p>
                    <h3 style="font-size: 32px; font-weight: bold;">{{ $total_terjual }} Unit</h3>
                </div>
            </div>

            <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="font-size: 18px; font-weight: bold;">Riwayat Lengkap Penjualan</h3>
                    <button onclick="window.print()" style="background: #1e293b; color: white; padding: 8px 15px; border-radius: 8px; cursor: pointer; font-weight: bold; border: none;">
                        🖨️ CETAK LAPORAN
                    </button>
                </div>

                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                            <th style="padding: 15px; text-align: left;">Waktu</th>
                            <th style="padding: 15px; text-align: left;">Nama Barang</th>
                            <th style="padding: 15px; text-align: center;">Jumlah</th>
                            <th style="padding: 15px; text-align: right;">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $t)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 15px; color: #64748b;">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td style="padding: 15px; font-weight: bold;">{{ $t->product->nama_produk }}</td>
                            <td style="padding: 15px; text-align: center;">{{ $t->jumlah_beli }}</td>
                            <td style="padding: 15px; text-align: right; color: #16a34a; font-weight: bold;">
                                Rp {{ number_format($t->total_bayar, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="padding: 40px; text-align: center; color: #94a3b8;">Belum ada data transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>