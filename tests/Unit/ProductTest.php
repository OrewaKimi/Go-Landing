<?php

namespace Tests\Unit;

use App\Models\Product;
use Tests\TestCase;

class ProductTest extends TestCase
{
    public function test_product_has_correct_attributes()
    {
        $product = Product::factory()->create([
            'name' => 'Test Product',
            'price' => 100000,
            'discount_price' => 80000,
        ]);

        $this->assertEquals('Test Product', $product->name);
        $this->assertEquals(100000, $product->price);
        $this->assertEquals(80000, $product->discount_price);
    }

    public function test_product_can_calculate_discount_percentage()
    {
        $product = Product::factory()->create([
            'price' => 100000,
            'discount_price' => 80000,
        ]);

        $this->assertEquals(20, $product->discount_percentage);
    }

    public function test_product_has_discount()
    {
        $product = Product::factory()->create([
            'price' => 100000,
            'discount_price' => 80000,
        ]);

        $this->assertTrue($product->hasDiscount());
    }

    public function test_product_without_discount()
    {
        $product = Product::factory()->create([
            'price' => 100000,
            'discount_price' => null,
        ]);

        $this->assertFalse($product->hasDiscount());
    }

    public function test_product_in_stock()
    {
        $product = Product::factory()->create(['stock' => 10]);
        $this->assertTrue($product->isInStock());
    }

    public function test_product_out_of_stock()
    {
        $product = Product::factory()->create(['stock' => 0]);
        $this->assertFalse($product->isInStock());
    }

    public function test_product_slug_is_auto_generated()
    {
        $product = Product::factory()->create(['name' => 'Test Product']);
        $this->assertEquals('test-product', $product->slug);
    }

    public function test_product_scope_active()
    {
        Product::factory()->create(['is_active' => true]);
        Product::factory()->create(['is_active' => false]);

        $active = Product::active()->count();
        $this->assertEquals(1, $active);
    }

    public function test_product_decrements_stock()
    {
        $product = Product::factory()->create(['stock' => 10, 'sold' => 0]);
        $product->decrementStock(5);

        $this->assertEquals(5, $product->stock);
        $this->assertEquals(5, $product->sold);
    }

    public function test_product_increments_stock()
    {
        $product = Product::factory()->create(['stock' => 5, 'sold' => 5]);
        $product->incrementStock(5);

        $this->assertEquals(10, $product->stock);
        $this->assertEquals(0, $product->sold);
    }
}
