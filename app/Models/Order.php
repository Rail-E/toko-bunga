<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'user_id',
    'product_id',
    'jumlah',
    'total_harga',
    'no_telepon',
    'waktu_pengambilan',
    'status_pesanan',
    'bukti_pembayaran',
    'status_pembayaran',
];

protected $casts = [
    'waktu_pengambilan' => 'datetime',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}