<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContentMCQ extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    protected $hidden = ['created_at','updated_at'];
    
    protected $casts = [
        'options' => 'array',
    ];
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
