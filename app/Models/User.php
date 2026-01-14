<?php
// ====================================
// app/Models/User.php
// ====================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'verification_code',
        'verification_code_expires_at',
        'email_verified_at',
        'balance',
        'google_id',
        'facebook_id',
        'provider_avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Role Checks
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPembeli(): bool
    {
        return $this->role === 'pembeli';
    }

    // Relationships
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    // Helper Methods
    public function getTotalSpentAttribute()
    {
        return $this->orders()
            ->whereIn('status', ['paid', 'completed'])
            ->sum('total_amount');
    }

    public function getTotalOrdersAttribute()
    {
        return $this->orders()->count();
    }

    public function getCartItemsCountAttribute()
    {
        return $this->carts()->sum('quantity');
    }
}