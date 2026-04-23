<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Intervention\Image\Facades\Image;

class CourseController extends Controller
{
    use ApiResponse;

    // 📥 GET ALL COURSES
    public function index(Request $request)
    {
        $query = Course::query();

        // 🔍 Search
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 📂 Category filter
        if ($request->filled('categories')) {
            $cats = explode(',', $request->categories);
            $query->whereIn('category_id', $cats);
        }

        $courses = $query->select('id','title','price','image','category_id')
                         ->latest()
                         ->paginate(6);

        // 🖼️ Image URL fix
        $courses->getCollection()->transform(function ($course) {

            if ($course->image && file_exists(public_path('storage/' . $course->image))) {
                $course->image = asset('storage/' . $course->image);
            } else {
                $course->image = asset('images/default-course.jpg');
            }

            return $course;
        });

        return $this->success($courses, 'Courses fetched successfully');
    }

    // 📄 SINGLE COURSE
    public function show($id)
    {
        $course = Course::with(['lessons','reviews'])->find($id);

        if (!$course) {
            return $this->error('Course not found', 404);
        }

        if ($course->image && file_exists(public_path('storage/' . $course->image))) {
            $course->image = asset('storage/' . $course->image);
        } else {
            $course->image = asset('images/default-course.jpg');
        }

        return $this->success($course, 'Course details');
    }

    // ➕ CREATE COURSE
    public function store(Request $req)
    {
        $req->validate([
            'title' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:2048'
        ]);

        $imagePath = null;

        // 🔥 IMAGE UPLOAD + COMPRESS
        if ($req->hasFile('image')) {

            $image = $req->file('image');
            $filename = time() . '.jpg';

            $folderPath = public_path('storage/course-image');

            // create folder if not exists
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0755, true);
            }

            $img = Image::make($image)
                ->resize(600, null, function ($constraint) {
                    $constraint->aspectRatio();
                })
                ->encode('jpg', 70);

            $img->save($folderPath . '/' . $filename);

            $imagePath = 'course-image/' . $filename;
        }

        $course = Course::create([
            'title' => $req->title,
            'category_id' => $req->category_id,
            'price' => $req->price,
            'image' => $imagePath,
            'user_id' => auth()->id()
        ]);

        return $this->success($course, 'Course Created Successfully');
    }

    // ✏️ UPDATE COURSE
    public function update(Request $req, $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return $this->error('Course not found', 404);
        }

        $req->validate([
            'title' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:2048'
        ]);

        $imagePath = $course->image;

        // 🔥 IMAGE UPDATE
        if ($req->hasFile('image')) {

            $image = $req->file('image');
            $filename = time() . '.jpg';

            $folderPath = public_path('storage/course-image');

            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0755, true);
            }

            $img = Image::make($image)
                ->resize(600, null, function ($constraint) {
                    $constraint->aspectRatio();
                })
                ->encode('jpg', 70);

            $img->save($folderPath . '/' . $filename);

            $imagePath = 'course-image/' . $filename;
        }

        $course->update([
            'title' => $req->title,
            'category_id' => $req->category_id,
            'price' => $req->price,
            'image' => $imagePath
        ]);

        return $this->success($course, 'Course Updated Successfully');
    }

    // ❌ DELETE COURSE
    public function destroy($id)
    {
        $course = Course::find($id);

        if (!$course) {
            return $this->error('Course not found', 404);
        }

        // 🧹 delete image file
        if ($course->image && file_exists(public_path('storage/' . $course->image))) {
            unlink(public_path('storage/' . $course->image));
        }

        $course->delete();

        return $this->success([], 'Course Deleted Successfully');
    }
}