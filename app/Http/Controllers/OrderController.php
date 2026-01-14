<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display orders list
     */
    public function index()
    {
        $orders = Order::with(['items.product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
        
        return view('orders.index', compact('orders'));
    }

    /**
     * Display single order
     */
    public function show($id)
    {
        $order = Order::with(['items.product', 'user'])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        
        return view('orders.show', compact('order'));
    }

    /**
     * Cancel order (only if pending)
     */
    public function cancel($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        
        if (!$order->canBeCancelled()) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan');
        }
        
        $order->cancel();
        
        return back()->with('success', 'Pesanan berhasil dibatalkan');
    }

    /**
     * Upload payment proof
     */
    public function uploadPayment(Request $request, $id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        
        if (!$order->isPending()) {
            return back()->with('error', 'Pesanan sudah dibayar atau dibatalkan');
        }
        
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'payment_method' => 'required|in:transfer,credit_card,e_wallet,cod',
        ]);
        
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = 'payment_' . $order->order_number . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payments', $filename, 'public');
            
            $order->update([
                'payment_proof' => $path,
                'payment_method' => $request->payment_method,
            ]);
            
            return back()->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
        }
        
        return back()->with('error', 'Gagal upload bukti pembayaran');
    }

    /**
     * Handle payment success from Snap callback (for local testing/simulator)
     */
    public function handleSuccess(Request $request)
    {
        $orderNumber = $request->query('order_id');
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status === 'pending') {
            $order->markAsPaid('midtrans');
        }

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }
}