<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grade extends Model
{
    /** @use HasFactory<\Database\Factories\GradeFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description', 'stage_id'];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function terms()
    {
        return $this->hasMany(Term::class);
    }
}
