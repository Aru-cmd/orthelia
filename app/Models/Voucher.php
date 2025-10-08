<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $guarded = ['id'];

    public function categories() { return $this->belongsToMany(Category::class); }
    public function products() { return $this->belongsToMany(Product::class); } // Untuk produk spesifik
    public function orders() { return $this->hasMany(Order::class); }
}
