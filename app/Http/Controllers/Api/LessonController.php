<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lesson;

class LessonController extends Controller
{
     public function index(Request $request, Course $course)
    {
        // Load lessons with instructor info
        $lessons = $course->lessons()->with('instructor:id,name')->get();

        return response()->json([
            'course' => $course->only(['id', 'title']),
            'lessons' => $lessons
        ]);
    }

    // 🔹 Store New Lesson
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'video_url' => 'required|url',
            'duration' => 'nullable|integer'
        ]);

        // Optional: auto convert YouTube link to embed
        $videoUrl = $request->video_url;
        if (str_contains($videoUrl, 'watch?v=')) {
            $videoUrl = str_replace('watch?v=', 'embed/', $videoUrl);
            $videoUrl = strtok($videoUrl, '&'); // remove extra parameters
        }

        $lesson = Lesson::create([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'video_url' => $videoUrl,
            'duration' => $request->duration
        ]);

        return response()->json([
            'message' => 'Lesson created successfully',
            'lesson' => $lesson
        ], 201);
    }

    // 🔹 Get Lessons by Course
    public function getByCourse($courseId)
    {
        $lessons = Lesson::where('course_id', $courseId)->get();

        return response()->json($lessons);
    }
}