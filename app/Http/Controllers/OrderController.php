<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Services\NotificationService;

class OrderController extends Controller
{
    // admin confirm -> ubah ke dikemas
    public function confirm($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'dikemas';
        $order->save();

        // TAMBAH NOTIFIKASI: Status pesanan berubah
        NotificationService::createOrderNotification(
            $order->user_id,
            $order->id,
            'dikemas',
            $order->order_number
        );

        return back()->with('success','Order dikonfirmasi (dikemas).');
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        $order->status = $request->status;
        $order->save();

        // TAMBAH NOTIFIKASI: Status pesanan berubah
        if ($oldStatus !== $request->status) {
            NotificationService::createOrderNotification(
                $order->user_id,
                $order->id,
                $request->status,
                $order->order_number
            );
        }

        return back()->with('success','Status order diupdate.');
    }

    public function cancel($id)
    {
        $order = Order::findOrFail($id);
        if ($order->status === 'pending') {
            $order->status = 'dibatalkan';
            $order->save();

            // TAMBAH NOTIFIKASI: Pesanan dibatalkan
            NotificationService::createOrderNotification(
                $order->user_id,
                $order->id,
                'dibatalkan',
                $order->order_number
            );

            return back()->with('success','Order dibatalkan.');
        }
        return back()->with('error','Tidak bisa batalkan order yang sudah diproses.');
    }
}