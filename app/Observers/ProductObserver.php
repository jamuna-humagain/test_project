<?php

namespace App\Observers;

use App\Models\Product;
use Log;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        Log::info('New product created',[
            'product_id'=>$product->id,
            'name'=>$product->name,
            'description'=>$product->description,
            'price'=>$product->price,
            'stock'=>$product->stock,

        ]);
    }

    public function creating(Product $product) : void
    {
        Log::info('New product creating',[
            'product_id'=>$product->id,
            'name'=>$product->name,
        ]);
    }

    public function updating(Product $product) : void{
        Log::info('product is updating',[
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


    public function updated(Product $product): void
    {
        if($product->wasChanged('price')){
        Log::info('product price changed',[
            'product_id'=>$product->id,
            'old_price'=>$product->getOriginal('price'),
            'new_price'=>$product->price,
        ]);
        }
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
