<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'free_delivery_threshold',
])]
class StoreSetting extends Model
{
    protected $casts = [
        'free_delivery_threshold' => 'decimal:2',
    ];

    public static function threshold(float $default = 5000): float
    {
        return (float) (static::query()->value('free_delivery_threshold') ?? $default);
    }
}
