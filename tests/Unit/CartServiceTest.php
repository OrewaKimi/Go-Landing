<?php

namespace Tests\Unit;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    protected CartService $cartService;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cartService = new CartService();
        $this->user = User::factory()->create();
    }

    public function test_can_add_product_to_cart()
    {
        $product = Product::factory()->create(['stock' => 10]);

        $result = $this->cartService->addToCart($this->user->id, $product->id);

        $this->assertTrue($result);
        $this->assertDatabaseHas('carts', [
            'user_id' => $this->user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_cannot_add_inactive_product_to_cart()
    {
        $product = Product::factory()->create(['is_active' => false]);

        $result = $this->cartService->addToCart($this->user->id, $product->id);

        $this->assertFalse($result);
    }

    public function test_cannot_add_out_of_stock_product_to_cart()
    {
        $product = Product::factory()->create(['stock' => 0]);

        $result = $this->cartService->addToCart($this->user->id, $product->id);

        $this->assertFalse($result);
    }

    public function test_can_remove_product_from_cart()
    {
        $product = Product::factory()->create();
        Cart::factory()->create([
            'user_id' => $this->user->id,
            'product_id' => $product->id,
        ]);

        $cart = Cart::where('user_id', $this->user->id)->first();
        $result = $this->cartService->removeFromCart($this->user->id, $cart->id);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);
    }

    public function test_can_clear_cart()
    {
        Product::factory(3)->create()->each(function ($product) {
            Cart::factory()->create([
                'user_id' => $this->user->id,
                'product_id' => $product->id,
            ]);
        });

        $result = $this->cartService->clearCart($this->user->id);

        $this->assertTrue($result);
        $this->assertEquals(0, Cart::where('user_id', $this->user->id)->count());
    }

    public function test_can_calculate_cart_total()
    {
        $products = Product::factory(2)->create(['price' => 100000]);

        foreach ($products as $product) {
            Cart::factory()->create([
                'user_id' => $this->user->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price,
            ]);
        }

        $total = $this->cartService->getCartTotal($this->user->id);
        $this->assertEquals(200000, $total);
    }

    public function test_can_validate_cart()
    {
        $activeProduct = Product::factory()->create(['is_active' => true]);
        Cart::factory()->create([
            'user_id' => $this->user->id,
            'product_id' => $activeProduct->id,
        ]);

        $validation = $this->cartService->validateCart($this->user->id);

        $this->assertTrue($validation['valid']);
        $this->assertEmpty($validation['invalid_products']);
    }
}
