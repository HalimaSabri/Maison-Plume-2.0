<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'contact_person',
        'phone',
        'address',
        'tax_id',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTotalRevenueAttribute()
    {
        return $this->orderItems()->sum('total');
    }

    public function getTotalOrdersAttribute()
    {
        return $this->orderItems()->distinct('order_id')->count('order_id');
    }

    public function getTotalProductsAttribute()
    {
        return $this->products()->count();
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }
}
