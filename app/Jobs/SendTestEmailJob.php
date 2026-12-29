<?php

namespace App\Jobs;

use App\Mail\TestEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use Log;
use Mail;
use Throwable;

class SendTestEmailJob implements ShouldQueue
{
    use Dispatchable,InteractsWithQueue,Queueable,SerializesModels;

    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $orderId,
        public string $email,
        public string $customerName,
        public string $orderNumber,
        public float $orderAmount
    )
    {
        
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->email)->send(new TestEmail(
            $this->customerName,
            $this->orderNumber,
            $this->orderAmount
        ));

        Order::where('id',$this->orderId)
        ->update([
            'email_status'=>'sent'
        ]);
    }

    public function failed(Throwable $exception):void
    {

    Order::where('id'.$this->orderId)
    ->update([
        'email_status'=>'failed'
    ]);
        Log::error('Order confirmatiom email permanently failed.',[
            'order_id'=>$this->orderId,
            'email' => $this->email,
            'order_number'=>$this->orderNumber,
            'error'=>$exception->getMessage(),
        ]);
    }
}

