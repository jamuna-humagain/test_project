<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class RecordOrderActivity
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        Log::info('Order activity recorded',[
            'order_id'=>$event->order->id,
            'customer_id'=>$event->order->customer_id,
            'total_amount'=>$event->order->total_amounts,
            'status'=>$event->order->status,

        ]);
    }
}
