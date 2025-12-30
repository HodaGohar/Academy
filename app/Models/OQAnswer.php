<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OQAnswer extends Model
{
    protected $fillable = [
        'content_open_question_id',
        'user_id',
        'answer',
        'is_correct',
        'is_approved',
        'score'
    ];

    public function question()
    {
        return $this->belongsTo(ContentOpenQuestion::class,'content_open_question_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
