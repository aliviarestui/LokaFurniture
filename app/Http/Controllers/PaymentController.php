<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\StockLog;
use Midtrans\Config;
use Midtrans\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function handleNotification(Request $request)
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');

        try {
            // Baca dari raw input sesuai struktur asli kamu
            $payload = $request->all();

            $orderId           = $payload['order_id'] ?? null;
            $transactionStatus = $payload['transaction_status'] ?? null;
            $fraudStatus       = $payload['fraud_status'] ?? null;
            $paymentType       = $payload['payment_type'] ?? null;

            if (!$orderId) {
                return response()->json(['message' => 'Invalid payload'], 400);
            }

            $order = Order::where('order_number', $orderId)->first();

            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            // Memulai Transaksi Database agar aman
            DB::beginTransaction();

            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $this->processPaidOrder($order, $paymentType);
                }
            } elseif ($transactionStatus == 'settlement') {
                $this->processPaidOrder($order, $paymentType);
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $order->status = 'cancelled';
                $order->save();
           } elseif ($transactionStatus == 'pending') {
                $order->status = 'waiting_payment';
                $order->save();
            }

            DB::commit();
            return response()->json(['message' => 'OK']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Webhook error: ' . $e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * Helper Function untuk memproses order yang sudah lunas
     * Menghindari duplikasi kode antara capture & settlement
     */
    private function processPaidOrder($order, $paymentType)
    {
        // Pastikan kita hanya memproses stok jika status sebelumnya BELUM paid
        if ($order->status !== 'paid') {
            $order->status       = 'paid';
            $order->payment_type = $paymentType;
            $order->confirmed_at = now();
            $order->save();

            // Logika Pengurangan Stok
            $order->load('items.variant'); // Pastikan relasi variant ada di model OrderItem

            foreach ($order->items as $item) {
                $variant = ProductVariant::find($item->product_variant_id);

                if ($variant) {
                    // Potong Stok
                    $variant->decrement('stock', $item->quantity);

                    // Catat ke StockLog sesuai struktur di OrderController kamu
                    StockLog::create([
                        'product_variant_id' => $variant->id,
                        'user_id'            => $order->user_id, // Dicatat atas nama pembeli
                        'quantity'           => $item->quantity,
                        'stock_after'        => $variant->stock,
                        'type'               => 'keluar',
                        'note'               => "Pembayaran Midtrans Berhasil (#{$order->order_number})",
                    ]);
                }
            }
        }
    }
}