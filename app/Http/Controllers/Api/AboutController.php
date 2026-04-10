<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class AboutController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => [
                'title' => 'About Our Platform',
                'description' => 'We provide high quality courses to help you grow your career.',
                'mission' => 'Empower students with real-world skills',
                'vision' => 'Become top e-learning platform in India',
            ]
        ]);
    }
}
