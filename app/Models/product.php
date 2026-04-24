<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'products';

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
    ];

    /**
     * Relasi ke Tabel Transaction
     * Satu produk bisa memiliki banyak catatan transaksi penjualan
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}