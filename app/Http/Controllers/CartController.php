<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;


class CartController extends Controller
{
     public function add(Request $request)
    {
        Cart::create([
            'user_id' => auth()->id(),
            'course_id' => $request->course_id
        ]);

        return response()->json(['message' => 'Added to cart']);
    }

    // Get cart
    public function index()
    {
        return Cart::with('course')
            ->where('user_id', auth()->id())
            ->get();
    }
}
