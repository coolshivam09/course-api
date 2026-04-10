<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Hidden Fields
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // 🔐 Role (admin / instructor / student)
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // 👨‍🏫 Courses created by instructor
    public function courses()
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    // 🎓 Courses enrolled by student (many-to-many)
    public function enrolledCourses()
    {
        return $this->belongsToMany(
            Course::class,
            'enrollments',
            'student_id',
            'course_id'
        )->withTimestamps();
    }

    // 📋 Enrollment records
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    // ⭐ Reviews given by student
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // 💳 Payments made by student
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods (Role Checks)
    |--------------------------------------------------------------------------
    */

    public function isAdmin()
    {
        return $this->role && $this->role->name === 'admin';
    }

    public function isInstructor()
    {
        return $this->role && $this->role->name === 'instructor';
    }

    public function isStudent()
    {
        return $this->role && $this->role->name === 'student';
    }

}