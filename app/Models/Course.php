<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'title',
        'description',
        'image',
        'price',
        'lessons',
        'students',
        'subject_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function students()
    {
        // return $this->belongsToMany(User::class, 'course_user', 'course_id', 'user_id')
        //         ->withTimestamps();
        return $this->belongsToMany(User::class)
            ->withPivot([
                'transaction_id',
                'purchased_at',
            ])
            ->withTimestamps();
    }
}
