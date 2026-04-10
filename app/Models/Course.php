<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'instructor_id',
        'price',
        'published_at',
        'language',
        'level',
        'rating'
];

public function instructor()
{
    return $this->belongsTo(User::class, 'instructor_id');
}

public function category()
{
    return $this->belongsTo(Category::class);
}

public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}

public function students()
{
    return $this->belongsToMany(
        User::class,
        'enrollments',
        'course_id',
        'student_id'

    )->withTimestamps();
}

public function lessons()
{
    return $this->hasMany(Lesson::class);


}
public function reviews()
{
    return $this->hasMany(Review::class);
}
}
