<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Enrollment;

class StudentProfileController extends Controller
{
    // 🎓 Get logged-in student profile
    public function profile()
    {
        $student = Auth::user();

        return response()->json([
            'data' => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'created_at' => $student->created_at,
            ]
        ], 200);
    }

    // 📚 Get enrolled courses with FULL details
    public function courses()
    {
        $student = Auth::user();

        if (!$student) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $enrollments = Enrollment::with(['course.instructor'])
            ->where('student_id', $student->id)
            ->get();

        $courses = $enrollments->map(function ($enroll) {

            if (!$enroll->course) {
                return null; // safety check
            }

            return [
                'id' => $enroll->course->id,
                'title' => $enroll->course->title,
                'description' => $enroll->course->description,
                'duration' => $enroll->course->duration,
                'price' => $enroll->course->price,
                'instructor' => [
                    'id' => $enroll->course->instructor->id ?? null,
                    'name' => $enroll->course->instructor->name ?? "N/A",
                ],
                'progress' => $enroll->progress ?? 0,
                'enrolled_at' => $enroll->created_at,
            ];
        })->filter()->values();

        return response()->json([
            'data' => $courses
        ], 200);
    }

    // ✏ Update student profile
    public function updateProfile(Request $request)
    {
        $student = Auth::user();

        if (!$student) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->id,
        ]);

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return response()->json([
            'message' => 'Profile updated successfully',
            'data' => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
            ]
        ], 200);
    }

    // 🔐 Change password
    public function changePassword(Request $request)
    {
        $student = Auth::user();

        if (!$student) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'current' => 'required|string',
            'new' => 'required|string|min:6|confirmed',
        ]);

        if (!Hash::check($request->current, $student->password)) {
            return response()->json([
                'message' => 'Current password is incorrect'
            ], 422);
        }

        $student->update([
            'password' => Hash::make($request->new)
        ]);

        return response()->json([
            'message' => 'Password changed successfully'
        ], 200);
    }
}