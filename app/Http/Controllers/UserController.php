<?php

namespace App\Http\Controllers;

use App\enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{

    public function index() {
        $users = User::all();
        
        if ($users->isNotEmpty()) {
            return response()->json($users, 200);
        }

        return response()->json(['error' => 'No data found'], 404);
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'name' => 'required|string|max:60',
            'email' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8|max:100',
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $user = User::create($validatedData);    
        return response()->json($user, 201);
    }
    
    public function show(User $user)
    {
        return response()->json($user, 200);
    }
}
