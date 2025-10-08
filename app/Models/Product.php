<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = ['id'];

    public function category() { return $this->belongsTo(Category::class); }
    public function variants() { return $this->hasMany(ProductVariant::class); }
    public function tags() { return $this->belongsToMany(Tag::class); }
    public function vouchers() { return $this->belongsToMany(Voucher::class); } // Untuk produk spesifik

}
