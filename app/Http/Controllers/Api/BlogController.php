<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('id', 'desc')->get();

        return response()->json($blogs);
    }

    public function show($id)
    {
        $blog = Blog::find($id);

        if(!$blog){
            return response()->json(['message'=>'Blog not found'],404);
        }

        return response()->json($blog);
    }
}
