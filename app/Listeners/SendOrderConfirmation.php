<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendOrderConfirmation implements ShouldQueue
{
    /**
     * Create the event listener.
     */

    public $tries = 3;
    public $backoff = 10;
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        Log::info('Order confirmation triggered',[
            'order_id'=>$event->order->id,
            'customer_id'=>$event->order->customer_id,
            'total'=>$event->order->total_amounts,

        ]);
    }

    // public function handle(OrderPlaced $event): void
    // {
    //     Log::info('Attempting order confirmation',[
    //         'order_id'=>$event->order->id,
    //     ]);
    //     throw new \RuntimeException('Testing queue retry behaviour');
    // }
    public function failed(OrderPlaced $event, Throwable $exception): void
    {
        Log::info('Order confirmation permanently failed',[
            'order_id'=>$event->order->id,
            'error'=>$exception->getMessage(),
        ]);
    }
}
