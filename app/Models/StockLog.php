<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_variant_id',
        'user_id', // Pastikan ini masuk fillable jika diisi manual
        'quantity',
        'stock_after',
        'type',
        'note'
    ];

    /**
     * Relasi ke Variant
     */
    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /**
     * Relasi ke Product melalui Variant
     */
    public function product()
    {
        return $this->hasOneThrough(
            \App\Models\Product::class,
            \App\Models\ProductVariant::class,
            'id', // foreign key di variants
            'id', // foreign key di products
            'product_variant_id', // foreign key di stock_logs
            'product_id' // foreign key di variants ke products
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name' => 'Sistem/Terhapus'
        ]);
    }
}