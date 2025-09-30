<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if(!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Invalid login details'
            ], 401);
        }

        $user = Auth::user();

        if(request()->expectsJson()) {
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Login successful',
                'user' => $user,
                'token' => $token,
            ], 200);
        } else {
            request()->session()->regenerate();
            return response()->json([
                'message' => 'Login successful',
                'user' => $user,    
            ], 200);
        }
    }


    public function logout(Request $request) {
        if($request->expectsJson()) {
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'message' => "Logout successfully"
            ]);
        } else {
            auth()->guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
             return response()->json([
                'message' => "Logout successfully"
            ]);
        }
    }

    public function me(Request $request) {
        return response()->json([
            'user' => $request->user()
        ]);
    }
}
