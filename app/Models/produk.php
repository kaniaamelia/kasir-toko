<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'kategori_id',
        'kode_produk',
        'nama_produk',
        'stok',
        'harga_produk',
        'harga',
        'diskon'
    ];

    // Relasi Produk ke Kategori (many-to-one)
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Optional: Accessor untuk format harga
    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function getFormattedHargaProdukAttribute()
    {
        return 'Rp ' . number_format($this->harga_produk, 0, ',', '.');
    }
}