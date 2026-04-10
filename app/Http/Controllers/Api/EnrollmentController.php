<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class EnrollmentController extends Controller
{
    use ApiResponse;

    public function enroll(Request $req)
    {
        $enroll = Enrollment::create([
            'user_id'=>auth()->id(),
            'course_id'=>$req->course_id
        ]);

        return $this->success($enroll,'Enrolled Successfully');
    }

    public function myCourses()
    {
        $courses = auth()->user()->courses;

        return $this->success($courses);
    }
}