<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Penting untuk Hashing

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'created_at')->get();
        return response()->json($users);
    }

    // POST /api/users
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']), // Hash password
        ]);

        return response()->json($user, 201);
    }

    // GET /api/users/{id}
    public function show(User $user)
    {
        return response()->json($user);
    }

    // PUT /api/users/{id}
    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'sometimes|nullable|string|min:8',
        ]);

        $user->update($request->only('name', 'email'));

        if ($request->filled('password')) {
            $user->password = Hash::make($validatedData['password']);
            $user->save();
        }

        return response()->json($user);
    }

    // DELETE /api/users/{id}
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(null, 204);
    }
}