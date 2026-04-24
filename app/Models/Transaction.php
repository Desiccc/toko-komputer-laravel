<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'transactions';

    // Kolom yang boleh diisi
    protected $fillable = [
        'product_id',
        'jumlah_beli',
        'total_bayar',
    ];

    /**
     * Relasi balik ke Tabel Product
     * Satu transaksi dimiliki oleh satu produk tertentu
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}