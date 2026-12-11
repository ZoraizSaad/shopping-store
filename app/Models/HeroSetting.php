<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'badge',
    'title',
    'title_accent',
    'description',
    'primary_label',
    'primary_url',
    'secondary_label',
    'secondary_auth_label',
    'trust_1',
    'trust_2',
    'image',
])]
class HeroSetting extends Model {}
