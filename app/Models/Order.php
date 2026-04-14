<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'kurir_id', 
        'address_id', 
        'order_number', 
        'transaction_id',
        'total_price', 
        'shipping_cost', 
        'shipping_method', 
        'shipping_address',
        'notes',
        'status', 
        'payment_method', 
        'payment_type', 
        'snap_token',
        'confirmed_at',
        'shipped_at',
        'rating',  
        'review',
        'user_confirmed_at', // Tambahkan ini
        'receiver_name',
        'delivered_at',      // Waktu sampai
        'proof_of_delivery', // Path foto bukti
        'admin_note'         // Catatan admin
    ];

    /**
     * Casting dates agar otomatis menjadi objek Carbon
     */
    protected $casts = [
        'confirmed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'user_confirmed_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::addGlobalScope('user_isolation', function ($builder) {
            if (Auth::check() && Auth::user()->role === 'customer') {
                $builder->where('user_id', Auth::id());
            }
        });
    }

    public function shippingRate()
    {
        return $this->belongsTo(ShippingRate::class, 'shipping_rate_id');
    }
    /**
     * Relasi ke item pesanan (Produk-produk yang dibeli)
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function review()
    {
        // Pastikan nama model Anda adalah Review
        return $this->hasOne(Review::class, 'order_id');
    }

    /**
     * Relasi ke pembeli (Customer)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /**
     * Alias untuk user() jika ingin memanggil $order->customer
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke kurir yang bertugas
     */
    public function kurir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kurir_id');
    }

    /**
     * Relasi ke alamat (ID Alamat asli)
     */
    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }
}