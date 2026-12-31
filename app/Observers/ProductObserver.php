<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\ProductAudit;
use DB;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Support\Facades\Log;

class ProductObserver implements ShouldHandleEventsAfterCommit
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        
    Log::info('CREATED OBSERVER EXECUTED', [
    'product_id' => $product->id,
    'transaction_level' => DB::transactionLevel(),
]);
    
    Log::info('New product created',[
            'product_id'=>$product->id,
            'name'=>$product->name,
            'description'=>$product->description,
            'price'=>$product->price,
            'stock'=>$product->stock,

        ]);

        Log::info('Before creation audit',[
            'product_id'=>$product->id,
        ]);

        $audit = ProductAudit::create([
            'product_id'=>$product->id,
            'event'=>'created',
            'old_values'=>null,
            'new-values'=>$product->only([
                'category_id',
                'name',
                'description',
                'price',
                'stock',
                'images',
                'status',
            ]),
        ]);
        Log::info('AFTER creation audit',[
            'audit_id'=>$audit->id,
            'exists'=>$audit->exists,
            'new_values' => $audit->new_values,
        ]);
    }

    public function creating(Product $product): void
    {
        Log::info('product being created',[
            'product_id'=>$product->id,
            'name'=>$product->name,

        ]);
    }

    /**
     * Handle the Product "updated" event.
     */

    // public function updated(Product $product)
    // {
    //     Log::info('product updated',[
    //         'product_id'=>$product->id,
    //         'name'=>$product->name,
    //         'description'=>$product->description,
    //         'price'=>$product->price,
    //         'stock'=>$product->stock,
    //     ]);
    // }


    // public function updated(Product $product): void
    // {
    //     if($product->wasChanged('price')){
    //     Log::info('product price changed',[
    //         'product_id'=>$product->id,
    //         'old_price'=>$product->getOriginal('price'),
    //         'new_price'=>$product->price,
    //     ]);
    //     }
    // }

    public function updated(Product $product) : void
    {
        $changes = $product->getChanges();
        $previous = $product->getPrevious();

        $oldValues = [];
        $newValues = [];

        foreach($changes as $key => $newValue){
            if(in_array($key,['updated_at'])){
                continue;
            }
            $oldValues[$key] = $previous[$key] ?? null;
            $newValues[$key] = $newValue;
        }

        if(empty($newValues)){
            return;
        }
        ProductAudit::create([
            'product_id'=>$product->id,
            'event'=>'updated',
            'old_values'=>$oldValues,
            'new_values'=>$newValues
        ]);

    }
    
    public function updating(Product $product): void{
        Log::info('Product being updated',[
            'product_id'=>$product->id,
            'name'=>$product->name,
        ]);
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
         Log::info('Product deleted',[
            'product_id'=>$product->id,
            'name'=>$product->name,

        ]);
    }

    public function deleting(Product $product): void{
        Log::info('Product is about to be deleted',[
            'product_id'=>$product->id,
            'name'=>$product->name,

        ]);
    }

    public function saving(Product $product): void 
    {
        Log::info('product is being saved',[
            'product_id'=>$product->id,
            'name'=>$product->name,
        ]);
    }

    public function saved(Product $product): void{
        Log::info('product saved',[
            'product_id'=>$product->id,
            'name'=>$product->name,
        ]);
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Product $product): void
    {
       
    }
}
