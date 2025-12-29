<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'total',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function updateTotal()
    {
        $this->total = $this->cartItems()->sum('subtotal');
        $this->save();
    }

    public function addItem($productId, $quantity = 1)
    {
        $product = Product::findOrFail($productId);
        
        if ($product->stock < $quantity) {
            throw new \Exception('Not enough stock');
        }

        $cartItem = $this->cartItems()->where('product_id', $productId)->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->subtotal = $cartItem->quantity * $cartItem->price;
            $cartItem->save();
        } else {
            $cartItem = $this->cartItems()->create([
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $product->current_price,
                'subtotal' => $quantity * $product->current_price,
            ]);
        }

        $this->updateTotal();
        return $cartItem;
    }

    public function removeItem($productId)
    {
        $cartItem = $this->cartItems()->where('product_id', $productId)->first();
        
        if ($cartItem) {
            $cartItem->delete();
            $this->updateTotal();
        }

        return $cartItem;
    }

    public function updateItemQuantity($productId, $quantity)
    {
        $cartItem = $this->cartItems()->where('product_id', $productId)->firstOrFail();
        $product = $cartItem->product;

        if ($product->stock < $quantity) {
            throw new \Exception('Not enough stock');
        }

        if ($quantity <= 0) {
            return $this->removeItem($productId);
        }

        $cartItem->quantity = $quantity;
        $cartItem->subtotal = $quantity * $cartItem->price;
        $cartItem->save();

        $this->updateTotal();
        return $cartItem;
    }

    public function clear()
    {
        $this->cartItems()->delete();
        $this->updateTotal();
    }

    public function getTotalItemsAttribute()
    {
        return $this->cartItems()->sum('quantity');
    }
}
