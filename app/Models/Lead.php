<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'email',
    'company',
    'phone_country',
    'phone',
    'country',
    'intent',
    'industry',
    'stack_preference',
    'summary',
    'status',
    'source_url',
    'conversation_id',
])]
class Lead extends Model {}
