<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RecordOrderToKeuangan implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $orderId;

    public function __construct($orderId)
    {
        $this->orderId = $orderId;
    }

    public function handle()
    {
        $order = Order::find($this->orderId);
        
        if ($order && $order->status == 'completed' && !$order->tercatat_keuangan) {
            // Tandai sudah tercatat di keuangan
            $order->tercatat_keuangan = true;
            $order->tercatat_pada = now();
            $order->save();
            
            // Log ke sistem keuangan (tidak perlu buat record baru, cukup update order)
            \Log::info('Order #' . $order->invoice . ' telah tercatat di sistem keuangan', [
                'order_id' => $order->id,
                'total' => $order->total,
                'effective_date' => $order->effective_date
            ]);
        }
    }
}