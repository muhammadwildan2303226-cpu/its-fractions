<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosttestResult extends Model
{
    protected $fillable = [
        'user_id', 'score', 'total', 'kc_breakdown'
    ];

    protected $casts = [
        'kc_breakdown' => 'array'
    ];
}
