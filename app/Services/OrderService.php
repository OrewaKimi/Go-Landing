<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function createOrder(int $userId, string $paymentMethod): Order|false
    {
        $validation = $this->cartService->validateCart($userId);

        if (!$validation['valid']) {
            return false;
        }

        $carts = $this->cartService->getCartByUser($userId);

        if ($carts->isEmpty()) {
            return false;
        }

        DB::beginTransaction();

        try {
            $subtotal = $carts->sum(fn($cart) => $cart->subtotal);
            $discount = 0;
            $tax = 0;
            $total = $subtotal - $discount + $tax;

            $orderNumber = $this->generateOrderNumber($userId);

            /** @var \Illuminate\Contracts\Auth\Guard $guard */
            $guard = auth();
            /** @var User|null */
            $authUser = $guard->user();

            $order = Order::create([
                'user_id' => $userId,
                'order_number' => $orderNumber,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total_amount' => $total,
                'status' => 'pending',
                'payment_method' => $paymentMethod,
                'customer_name' => $authUser?->name ?? '',
                'customer_email' => $authUser?->email ?? '',
            ]);

            foreach ($carts as $cart) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'product_name' => $cart->product->name,
                    'quantity' => $cart->quantity,
                    'price' => $cart->price,
                    'discount' => 0,
                    'subtotal' => $cart->subtotal,
                ]);

                $cart->product->decrementStock($cart->quantity);
            }

            $this->cartService->clearCart($userId);

            DB::commit();

            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }

    public function updateOrderStatus(int $orderId, string $status): bool
    {
        $order = Order::find($orderId);

        if (!$order) {
            return false;
        }

        return match($status) {
            'paid' => $order->markAsPaid(),
            'completed' => $order->markAsCompleted(),
            'cancelled' => $order->cancel() ? true : false,
            default => false,
        };
    }

    public function getOrderStats(int $userId): array
    {
        $orders = Order::where('user_id', $userId)->get();

        return [
            'total_orders' => $orders->count(),
            'total_spent' => $orders->whereIn('status', ['paid', 'completed'])->sum('total_amount'),
            'pending_orders' => $orders->where('status', 'pending')->count(),
            'completed_orders' => $orders->where('status', 'completed')->count(),
        ];
    }

    protected function generateOrderNumber(int $userId): string
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(md5(time() . $userId), 0, 8));
    }
}
