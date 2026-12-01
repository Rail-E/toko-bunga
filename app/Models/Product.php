<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['nama_bunga', 'deskripsi', 'harga', 'stok', 'gambar'];
}
