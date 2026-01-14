<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->middleware('auth');
        $this->midtransService = $midtransService;
    }

    /**
     * Display cart
     */
    public function index()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
        
        // Update prices in case of price changes
        foreach ($carts as $cart) {
            if ($cart->product) {
                $currentPrice = $cart->product->final_price;
                if ($cart->price != $currentPrice) {
                    $cart->update(['price' => $currentPrice]);
                }
            }
        }
        
        $total = $carts->sum(function($cart) {
            return $cart->subtotal;
        });
        
        return view('cart.index', compact('carts', 'total'));
    }

    /**
     * Add product to cart
     */
    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        // Check if product is active and in stock
        if (!$product->is_active) {
            return back()->with('error', 'Produk tidak tersedia');
        }
        
        if (!$product->isInStock()) {
            return back()->with('error', 'Produk sedang habis');
        }
        
        // Check if already in cart
        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->first();
        
        if ($cart) {
            // Increment quantity
            if ($cart->quantity < $product->stock) {
                $cart->increment('quantity');
                $message = 'Jumlah produk di keranjang berhasil ditambah';
            } else {
                return back()->with('error', 'Stok produk tidak mencukupi');
            }
        } else {
            // Create new cart item
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'quantity' => 1,
                'price' => $product->final_price,
            ]);
            $message = 'Produk berhasil ditambahkan ke keranjang';
        }
        
        return back()->with('success', $message);
    }

    public function update(\App\Http\Requests\UpdateCartRequest $request, $cartId)
    {
        $cart = Cart::where('id', $cartId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $quantity = $request->input('quantity', 1);

        if ($quantity < 1) {
            return $this->remove($cartId);
        }

        if ($quantity > $cart->product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia');
        }

        $cart->update(['quantity' => $quantity]);

        return back()->with('success', 'Keranjang berhasil diupdate');
    }

    /**
     * Remove item from cart
     */
    public function remove($cartId)
    {
        $cart = Cart::where('id', $cartId)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        
        $cart->delete();
        
        return back()->with('success', 'Produk berhasil dihapus dari keranjang');
    }

    /**
     * Clear all cart items
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();
        
        return back()->with('success', 'Keranjang berhasil dikosongkan');
    }

    /**
     * Show payment methods
     */
    public function checkout()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kosong');
        }

        // Validate stock
        foreach ($carts as $cart) {
            if (!$cart->product->isInStock()) {
                return back()->with('error', "Produk {$cart->product->name} sudah habis");
            }
            if ($cart->quantity > $cart->product->stock) {
                return back()->with('error', "Stok {$cart->product->name} tidak mencukupi");
            }
        }

        // Calculate total
        $total = $carts->sum(function($cart) {
            return $cart->subtotal;
        });

        return view('cart.payment', compact('carts', 'total'));
    }

    public function processPayment(\App\Http\Requests\ProcessPaymentRequest $request)
    {

        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kosong');
        }

        // Validate stock again
        foreach ($carts as $cart) {
            if (!$cart->product->isInStock()) {
                return back()->with('error', "Produk {$cart->product->name} sudah habis");
            }
            if ($cart->quantity > $cart->product->stock) {
                return back()->with('error', "Stok {$cart->product->name} tidak mencukupi");
            }
        }

        DB::beginTransaction();

        try {
            // Calculate totals
            $subtotal = $carts->sum(function($cart) {
                return $cart->subtotal;
            });

            $discount = 0; // TODO: Implement discount logic
            $tax = 0; // TODO: Implement tax logic
            $total = $subtotal - $discount + $tax;

            // Generate order number
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(md5(time() . Auth::id()), 0, 8));

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $orderNumber,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total_amount' => $total,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'customer_name' => Auth::user()->name,
                'customer_email' => Auth::user()->email,
            ]);

            // Create order items and decrease stock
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

                // Decrease stock
                $cart->product->decrementStock($cart->quantity);
            }

            // Get Midtrans Snap Token
            $snapToken = $this->midtransService->getSnapToken($order);
            $order->update(['snap_token' => $snapToken]);

            // Clear cart
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}