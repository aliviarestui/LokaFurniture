<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id', // Tambahkan ini agar data variant_id bisa tersimpan
        'quantity',
        'price',
        'subtotal'
    ];

    public function product() 
    { 
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi ke Varian Produk
     */
    public function variant() 
    { 
        // Pastikan nama modelnya 'ProductVariant', jika berbeda silakan sesuaikan
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}