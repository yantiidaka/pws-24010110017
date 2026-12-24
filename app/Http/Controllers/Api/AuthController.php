<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! $token = auth('api')->attempt($data)) {
            return response()->json(['message' => 'Email atau password salah.'], 401);
        }

        return response()->json(['token' => $token, 'token_type' => 'bearer']);
    }

    public function me()
    {
        return response()->json(auth('api')->user());
    }
}