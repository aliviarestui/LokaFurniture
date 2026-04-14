<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Discount extends Model
{
    protected $fillable = [
        'name',
        'percentage',
        'start_date',
        'end_date'
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    public function getIsActiveAttribute()
    {
        return Carbon::now()->between($this->start_date, $this->end_date);
    }
}