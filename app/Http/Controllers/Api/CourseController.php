<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class CourseController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {

    
     $query = Course::query();

    // 🔍 Search
    if ($request->search) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // 🔥 Category Filter
    if ($request->categories) {
        $cats = explode(',', $request->categories);
        $query->whereIn('category_id', $cats);
    }

    $courses = $query->paginate(6);

    return response()->json([
        'data' => $courses
    ]);
    }

    public function show($id)
    {
        $course = Course::with('lessons','reviews')->find($id);

        if(!$course){
            return $this->error('Course not found',404);
        }

        return $this->success($course);
    }

    public function store(Request $req)
    {
        $req->validate([
            'title'=>'required',
            'category_id'=>'required',
            'price'=>'required'
        ]);

        $course = Course::create([
            ...$req->all(),
            'user_id'=>auth()->id()
        ]);

        return $this->success($course,'Course Created');
    }
}