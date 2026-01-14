<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    public function getCartByUser(int $userId): Collection
    {
        return Cart::with('product')
            ->where('user_id', $userId)
            ->get()
            ->each(function ($cart) {
                if ($cart->product && $cart->product->final_price !== $cart->price) {
                    $cart->updatePrice();
                }
            });
    }

    public function addToCart(int $userId, int $productId, int $quantity = 1): bool
    {
        $product = Product::find($productId);

        if (!$product || !$product->is_active || !$product->isInStock()) {
            return false;
        }

        $cart = Cart::firstOrCreate(
            ['user_id' => $userId, 'product_id' => $productId],
            ['quantity' => 0, 'price' => $product->final_price]
        );

        if ($cart->quantity + $quantity > $product->stock) {
            return false;
        }

        $cart->increment('quantity', $quantity);
        return true;
    }

    public function updateCartQuantity(int $userId, int $cartId, int $quantity): bool
    {
        $cart = Cart::where('id', $cartId)
            ->where('user_id', $userId)
            ->first();

        if (!$cart) {
            return false;
        }

        if ($quantity < 1) {
            return $this->removeFromCart($userId, $cartId);
        }

        if ($quantity > $cart->product->stock) {
            return false;
        }

        return $cart->update(['quantity' => $quantity]);
    }

    public function removeFromCart(int $userId, int $cartId): bool
    {
        return Cart::where('id', $cartId)
            ->where('user_id', $userId)
            ->delete() > 0;
    }

    public function clearCart(int $userId): bool
    {
        return Cart::where('user_id', $userId)->delete() > 0;
    }

    public function getCartTotal(int $userId): float
    {
        return $this->getCartByUser($userId)
            ->sum(fn($cart) => $cart->subtotal);
    }

    public function validateCart(int $userId): array
    {
        $carts = $this->getCartByUser($userId);

        $invalid = $carts->filter(function ($cart) {
            return !$cart->isValid();
        })->map(fn($cart) => $cart->product->name)->toArray();

        return [
            'valid' => empty($invalid),
            'invalid_products' => $invalid
        ];
    }
}
