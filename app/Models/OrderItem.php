<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'supplier_id',
        'quantity',
        'unit_price',
        'total',
        'product_name',
        'product_sku',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    protected static function booted()
    {
        static::creating(function ($orderItem) {
            $product = $orderItem->product;
            $orderItem->product_name = $product->name;
            $orderItem->product_sku = $product->sku;
            $orderItem->supplier_id = $product->supplier_id;
            $orderItem->total = $orderItem->quantity * $orderItem->unit_price;
        });
    }
}
