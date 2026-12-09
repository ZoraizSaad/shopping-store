<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id',
    'product_id',
    'size_id',
    'product_name',
    'size',
    'product_image',
    'price',
    'quantity',
    'line_total',
])]
class OrderItem extends Model
{
    protected $casts = [
        'size_id' => 'integer',
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'line_total' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function imageUrl(): ?string
    {
        if (! $this->product_image) {
            return null;
        }

        return str_starts_with($this->product_image, 'http')
            ? $this->product_image
            : asset('storage/'.$this->product_image);
    }
}
