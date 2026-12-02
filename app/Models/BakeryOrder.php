<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BakeryOrder extends Model
{
    use HasFactory;

    protected $table = 'bakery_orders';
    protected $primaryKey = 'order_id';

    protected $fillable = [
        'user_id',
        'customer_id',
        'cake_product_id',
        'pickup_datetime',
        'order_status',
    ];

    protected $casts = [
        'pickup_datetime' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function cakeProduct(): BelongsTo
    {
        return $this->belongsTo(CakeProduct::class, 'cake_product_id', 'cake_product_id');
    }

    public function customization(): HasOne
    {
        return $this->hasOne(Customization::class, 'order_id', 'order_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(OrderPayment::class, 'order_id', 'order_id');
    }
}
