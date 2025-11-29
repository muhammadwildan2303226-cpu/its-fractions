<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionChoice extends Model
{
    protected $fillable = [
        'question_id',
        'choice',
        'is_correct'
    ];

    public $timestamps = true;

    // Relasi ke Question
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
