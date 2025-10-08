<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = ['id'];

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function voucher() { return $this->belongsTo(Voucher::class); }
    public function paymentTransaction() { return $this->hasOne(PaymentTransaction::class); } // Relasi ke Duitku
    protected static function boot() {
        parent::boot();
        static::creating(function ($order) {
            $order->transaction_code = 'TRX' . str_pad(Order::max('id') + 1, 4, '0', STR_PAD_LEFT);
        });
}
}
