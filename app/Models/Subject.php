<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    /** @use HasFactory<\Database\Factories\SubjectFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description','image', 'term_id'];

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
