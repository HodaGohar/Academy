<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
class User extends Authenticatable
{

    use HasApiTokens , HasRoles ,  Notifiable,HasFactory;

    protected $guarded = [];


    protected $hidden = [
        'password',
        'remember_token',
    ];


    const TEACHER = 'teacher';
    const STUDENT = 'student';

    public static $types = [
        self::TEACHER,
        self::STUDENT,
    ];
    public static function getTypeLabels()
    {
        return [
            self::TEACHER => 'معلم',
            self::STUDENT => 'طالب',
        ];
    }
    public static function getTypeOptions()
{
    return [
        ['key' => self::TEACHER, 'label' => 'معلم'],
        ['key' => self::STUDENT, 'label' => 'طالب'],
    ];
}
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function scopeVerified($query){
        return $query->whereNotNull('email_verified_at');
    }
    public function isVerified(): bool
    {
        return $this->email_verified_at !== null;
    }


    public function courses()  {
        return $this->hasMany(Course::class);
    }
    public function PurchasedCourses()
    {
        return $this->belongsToMany(Course::class)
                    ->withPivot([
                        'transaction_id',
                        'purchased_at',
                        'status'
                    ])
                    ->withTimestamps();
    }

    public function hasPurchasedCourse($courseId)
    {
        return $this->PurchasedCourses()->where('course_id', $courseId)->exists();
    }
}
