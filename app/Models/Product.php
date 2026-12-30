<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
// use Log;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class,'category_id','id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function variants(): HasMany
{
    return $this->hasMany(ProductVariant::class);
}

public function attributes(): BelongsToMany
{
    return $this->belongsToMany(
        Attribute::class,
        'product_attributes'
    )->withTimestamps();
}

public function customFields(): HasMany
{
    return $this->hasMany(ProductCustomField::class);
}

//Registering  model event directly.
// protected static function booted() : void
// {
//     static::created(function(Product $product) {
//         Log::info('product created directly from model',[
//             'product_id' => $product->id,
//             'name'=>$product->name,
//         ]);
//     });
// }


public function audits():HasMany
{
    return $this->hasMany(ProductAudit::class);
}


}
