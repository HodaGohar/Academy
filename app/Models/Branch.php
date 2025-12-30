<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name','lesson_id','id'];

    protected $hidden = ['created_at','updated_at'];
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
    public function PDFs()
    {
        return $this->hasMany(ContentPDF::class);
    }

    public function videos()
    {
        return $this->hasMany(ContentVideo::class);
    }

    public function MCQs()
    {
        return $this->hasMany(ContentMCQ::class);
    }
    public function OpenQuestions()
    {
        return $this->hasMany(ContentOpenQuestion::class);
    }
    public function youtubes()
    {
        return $this->hasMany(ContentYoutube::class);
    }
}
