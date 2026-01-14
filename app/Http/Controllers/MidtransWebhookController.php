<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('order_number', $request->order_id)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transactionStatus = $request->transaction_status;
        $type = $request->payment_type;
        $orderId = $request->order_id;
        $fraud = $request->fraud_status;

        if ($transactionStatus == 'capture') {
            if ($type == 'credit_card') {
                if ($fraud == 'challenge') {
                    $order->update(['status' => 'pending']);
                } else {
                    $order->markAsPaid($type);
                }
            }
        } else if ($transactionStatus == 'settlement') {
            $order->markAsPaid($type);
        } else if ($transactionStatus == 'pending') {
            $order->update(['status' => 'pending']);
        } else if ($transactionStatus == 'deny') {
            $order->cancel();
        } else if ($transactionStatus == 'expire') {
            $order->cancel();
        } else if ($transactionStatus == 'cancel') {
            $order->cancel();
        }

        return response()->json(['message' => 'Webhook handled']);
    }
}
