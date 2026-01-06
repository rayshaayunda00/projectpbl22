<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdated;
use App\Jobs\RecordOrderToKeuangan;
use Illuminate\Contracts\Queue\ShouldQueue;

class RecordKeuanganWhenOrderCompleted implements ShouldQueue
{
    public function handle(OrderStatusUpdated $event)
    {
        $order = $event->order;
        $oldStatus = $event->oldStatus;
        $newStatus = $event->newStatus;
        
        // Jika order berubah menjadi completed/paid/delivered
        if (in_array($newStatus, ['completed', 'paid', 'delivered'])) {
            // Dispatch job untuk mencatat ke keuangan
            RecordOrderToKeuangan::dispatch($order->id)->delay(now()->addSeconds(10));
        }
    }
}