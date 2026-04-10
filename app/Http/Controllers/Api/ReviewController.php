<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class ReviewController extends Controller
{
    use ApiResponse;

    public function store(Request $req)
    {
        $req->validate([
            'rating'=>'required|integer|min:1|max:5'
        ]);

        $review = Review::create([
            'user_id'=>auth()->id(),
            'course_id'=>$req->course_id,
            'rating'=>$req->rating,
            'comment'=>$req->comment
        ]);

        return $this->success($review,'Review Added');
    }
}