<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PretestResult extends Model
{
    protected $fillable = [
        'user_id', 'score', 'total', 'answers'
    ];
}
