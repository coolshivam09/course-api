<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
use App\Models\User;

class Lesson extends Model
{
    protected $fillable = [
        'course_id',
        'instructor_id', // instructor id bhi store karo
        'title',
        'video_url',
        'duration',
    ];

    // Each lesson belongs to a course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Instructor who created the lesson
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
}