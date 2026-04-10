<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Hash;
use App\Traits\ApiResponse;

class AuthController extends Controller
{
    use ApiResponse;

   public function register(Request $req)
{
    $req->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|confirmed|min:6',
    ]);

    $user = User::create([
        'name' => $req->name,
        'email' => $req->email,
        'password' => $req->password,
        'role_id' => 3 // 🔥 important
    ]);

    return response()->json([
        'message' => 'User Registered Successfully',
        'user' => $user
    ]);
}


    public function login(Request $req)
    {
        $user = User::where('email',$req->email)->first();

        if(!$user || !Hash::check($req->password,$user->password)){
            return $this->error('Invalid credentials',401);
        }

        $token = $user->createToken('api')->plainTextToken;

        return $this->success(['token'=>$token], 'Login Success');
    }
}