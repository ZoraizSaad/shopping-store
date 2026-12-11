<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'icon',
    'title',
    'description',
    'sort_order',
])]
class HomepageFeature extends Model
{
    protected $casts = [
        'sort_order' => 'integer',
    ];
}
