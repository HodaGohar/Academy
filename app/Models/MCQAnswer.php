<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MCQAnswer extends Model
{
    protected $fillable = [
        'content_m_c_q_s_id',
        'user_id',
        'answer',
        'is_correct',
        'is_approved',
        'score'
    ];

    public function question()
    {
        return $this->belongsTo(ContentMCQ::class,'content_m_c_q_s_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
