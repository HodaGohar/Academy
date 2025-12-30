<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stage extends Model
{
    /** @use HasFactory<\Database\Factories\StageFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description', 'curriculum_id'];

    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
