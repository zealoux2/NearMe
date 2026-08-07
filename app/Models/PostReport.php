<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[UseFactory]
#[Fillable([
    'post_id',
    'user_id',
    'reason',
    'description',
])]

class PostReport extends Model
{
    //
}
