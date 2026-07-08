<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';

    protected $fillable = [
        'nama_produk',
        'harga',
        'deskripsi',
        'stok',
        'gambar'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'produk_id');
    }
}