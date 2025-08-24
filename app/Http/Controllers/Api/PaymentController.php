<?php
namespace App\Http\Controllers\Api;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\CoreApi;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Konfigurasi Midtrans
        Config::$serverKey = config('services.midtrans.serverKey');
        Config::$isProduction = config('services.midtrans.isProduction');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function create(Request $request)
    {
        $order = Order::with('car')->findOrFail($request->order_id);

        // Tentukan harga berdasarkan tipe mobil (ini bisa dibuat lebih dinamis)
        $priceMap = ['Kecil' => 50000, 'Sedang' => 75000, 'Besar' => 100000];
        $amount = $priceMap[$order->car->type] ?? 75000;

        // Buat data pembayaran di database kita
        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $amount,
        ]);

        // Siapkan data untuk dikirim ke Midtrans
        $payload = [
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id' => 'ORDER-' . $order->id . '-' . time(), // Order ID unik
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $order->car->customer->name,
                'phone' => $order->car->customer->phone_number,
            ]
        ];

        // Kirim permintaan ke Midtrans
        $midtransResponse = CoreApi::charge($payload);

        // Update record payment dengan response dari Midtrans
        $payment->transaction_id = $midtransResponse->transaction_id;
        $payment->raw_response = $midtransResponse;
        $payment->save();

        return response()->json($midtransResponse);
    }

    public function notificationHandler(Request $request)
    {
        // Terima notifikasi dari Midtrans
        $payload = $request->all();
        
        $orderId = str_replace('-' . time(), '', str_replace('ORDER-', '', $payload['order_id']));
        $payment = Payment::where('order_id', $orderId)->firstOrFail();
        
        if ($payload['transaction_status'] == 'capture' || $payload['transaction_status'] == 'settlement') {
            // 1. Update status pembayaran di tabel 'payments'
            $payment->update(['status' => 'success']);

            // 2. Update status pesanan di tabel 'orders'
            $order = $payment->order;
            $order->status = 'IN_QUEUE';
            $order->paid_at = now();

            // 3. Generate Nomor Antrian
            // Hitung mobil yang sedang antri atau dicuci hari ini
            $queueCount = Order::whereDate('created_at', today())
                                ->whereIn('status', ['IN_QUEUE', 'WASHING', 'COMPLETED'])
                                ->count();
            $order->queue_number = $queueCount;
            $order->save();

            if ($payload['transaction_status'] == 'capture' || $payload['transaction_status'] == 'settlement') {
                // ... (kode sebelumnya untuk update status & queue_number)
                $order->save();
            
                // Pemicu event real-time!
                broadcast(new OrderStatusUpdated($order->fresh()))->toOthers();
            }
        }

        return response()->json(['message' => 'Notification processed.']);
    }
}