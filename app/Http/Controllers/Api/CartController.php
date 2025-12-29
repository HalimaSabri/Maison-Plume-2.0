<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->user()->cart()->firstOrCreate([
            'user_id' => $request->user()->id
        ]);

        return response()->json([
            'items' => $cart->cartItems()->with('product')->get(),
            'total' => $cart->total,
            'totalItems' => $cart->total_items,
        ]);
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $request->user()->cart()->firstOrCreate([
            'user_id' => $request->user()->id
        ]);

        try {
            $cart->addItem($request->product_id, $request->quantity);
            
            return response()->json([
                'message' => 'Product added to cart',
                'items' => $cart->cartItems()->with('product')->get(),
                'total' => $cart->total,
                'totalItems' => $cart->total_items,
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0',
        ]);

        $cart = $request->user()->cart;

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        try {
            $cart->updateItemQuantity($request->product_id, $request->quantity);
            
            return response()->json([
                'message' => 'Cart updated',
                'items' => $cart->cartItems()->with('product')->get(),
                'total' => $cart->total,
                'totalItems' => $cart->total_items,
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function removeFromCart($productId)
    {
        $cart = auth()->user()->cart;

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $cart->removeItem($productId);

        return response()->json([
            'message' => 'Item removed from cart',
            'items' => $cart->cartItems()->with('product')->get(),
            'total' => $cart->total,
            'totalItems' => $cart->total_items,
        ]);
    }

    public function clearCart()
    {
        $cart = auth()->user()->cart;

        if ($cart) {
            $cart->clear();
        }

        return response()->json([
            'message' => 'Cart cleared',
            'items' => [],
            'total' => 0,
            'totalItems' => 0,
        ]);
    }
}
