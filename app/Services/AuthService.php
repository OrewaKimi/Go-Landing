<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function registerUser(array $data): User|false
    {
        try {
            return User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'pembeli',
                'email_verified_at' => now(),
            ]);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function updateUserProfile(User $user, array $data): bool
    {
        try {
            return $user->update([
                'name' => $data['name'] ?? $user->name,
                'email' => $data['email'] ?? $user->email,
                'phone' => $data['phone'] ?? $user->phone,
                'address' => $data['address'] ?? $user->address,
            ]);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function updateUserPassword(User $user, string $newPassword): bool
    {
        try {
            return $user->update([
                'password' => Hash::make($newPassword)
            ]);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function verifyPassword(User $user, string $password): bool
    {
        return Hash::check($password, $user->password);
    }

    public function deleteUserAccount(User $user): bool
    {
        try {
            $user->delete();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getUserStats(User $user): array
    {
        return [
            'total_orders' => $user->orders()->count(),
            'total_spent' => $user->orders()
                ->whereIn('status', ['paid', 'completed'])
                ->sum('total_amount'),
            'cart_items' => $user->carts()->count(),
            'reviews' => $user->reviews()->count(),
        ];
    }
}
