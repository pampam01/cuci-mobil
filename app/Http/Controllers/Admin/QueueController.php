<?php

namespace App\Http\Controllers\Admin;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    // Method ini akan dipanggil oleh tombol di dasbor admin nantinya
    public function updateStatus(Order $order, Request $request)
    {
        $newStatus = $request->input('status'); // misal: 'WASHING' atau 'COMPLETED'
        $order->status = $newStatus;

        if ($newStatus == 'WASHING') {
            $order->wash_started_at = now();
        } elseif ($newStatus == 'COMPLETED') {
            $order->completed_at = now();
        }
        
        $order->save();

        // Siarkan status baru ke halaman pelanggan
        broadcast(new OrderStatusUpdated($order->fresh()))->toOthers();

        return back()->with('success', 'Status order berhasil diubah!');
    }
}