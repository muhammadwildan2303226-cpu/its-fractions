<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'practice_result_id',
        'question_id',
        'user_answer',
        'correct_answer',
        'is_correct'
    ];

    public function result()
    {
        return $this->belongsTo(PracticeResult::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
