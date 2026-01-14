<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getSubtotalAttribute()
    {
        return $this->price * $this->quantity;
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function updatePrice(): void
    {
        $this->update([
            'price' => $this->product->final_price
        ]);
    }

    public function incrementQuantity(int $qty = 1): void
    {
        $this->increment('quantity', $qty);
    }

    public function decrementQuantity(int $qty = 1): void
    {
        if ($this->quantity > $qty) {
            $this->decrement('quantity', $qty);
        } else {
            $this->delete();
        }
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function isValid(): bool
    {
        return $this->product && $this->product->is_active && $this->product->isInStock();
    }
}
