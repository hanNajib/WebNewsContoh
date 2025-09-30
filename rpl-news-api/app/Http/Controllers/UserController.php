<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() {
        $data = User::all();
        return response()->json([
            "message" => "List of users",
            "data" => $data
        ]);
    }

    public function create(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,reporter'
        ]); 

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return response()->json([
            "message" => "User created successfully",
            "data" => $user
        ], 201);
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,'.$id,
            'password' => 'sometimes|string|min:6',
            'role' => 'sometimes|in:admin,reporter'
        ]);

        $user = User::find($id);
        if(!$user) {
            return response()->json([
                "message" => "User not found"
            ], 404);
        }

        $user->update($request->only(['name', 'email', 'role']));

        return response()->json([
            "message" => "User updated successfully",
            "data" => $user
        ], 200);
    }

    public function delete($id) {
        $user = User::find($id);
        if(!$user) {
            return response()->json([
                "message" => "User not found"
            ], 404);
        }

        $user->delete();
        return response()->json([
            "message" => "User deleted successfully"
        ], 200);
    }
}
