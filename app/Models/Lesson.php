<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'cover_image',
        'type',
        'user_id',
        'course_id'
    ];

    const TYPE_VIDEO = 'video';
    const TYPE_PDF = 'pdf';
    const TYPE_YOUTUBE = 'youtube';
    const TYPE_MCQ = 'mcq';
    const TYPE_OPEN_QUESTION = 'open_question';

    public static $types = [
        self::TYPE_VIDEO,
        self::TYPE_PDF,
        self::TYPE_YOUTUBE,
        self::TYPE_MCQ,
        self::TYPE_OPEN_QUESTION
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function lessonContent()
    {
        return $this->hasMany(LessonContent::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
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
