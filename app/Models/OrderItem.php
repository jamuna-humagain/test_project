<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'product_variant',
        'variant_sku',
        'variant_details',
        'custom_fields',
        'quantity',
        'price',
        
    ];

    protected function casts(): array
{
    return [
        'price' => 'decimal:2',
        'variant_details' => 'array',
        'custom_fields' => 'array',
    ];
}

    public function order():BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product():BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

  public function productVariant():BelongsTo{
    return $this->belongsTo(ProductVariant::class);
  }
}
