<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address_id',
        'label',
        'recipient_name',
        'phone',
        'address',
        'province',    
        'city',      
        'district',  
        'village',     
        'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Indoregion (Disesuaikan agar pas dengan OrderController)
    public function province_rel()
    {
        return $this->belongsTo(Province::class, 'province', 'code');
    }

    public function city_rel()
    {
        return $this->belongsTo(City::class, 'city', 'code');
    }

    public function district_rel()
    {
        return $this->belongsTo(District::class, 'district', 'code');
    }

    public function village_rel()
    {
        return $this->belongsTo(Village::class, 'village', 'code');
    }
}