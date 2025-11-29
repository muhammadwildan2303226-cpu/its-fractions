<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kc_id',
        'score',
        'total'
    ];

    public function answers()
    {
        return $this->hasMany(PracticeAnswer::class);
    }
}
