<?php

namespace App\Http\Controllers\Auth;

use App\enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function store(Request $request) {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::enum(UserRole::class)],
            'contact' => [Rule::requiredIf($request->role === UserRole::Client->value), 'nullable', 'string'],
            'birth_date' => [Rule::requiredIf($request->role === UserRole::Client->value), 'nullable', 'string'],
            'bio' => [Rule::requiredIf($request->role === UserRole::Barber->value), 'nullable', 'string'],
            'actived' => ['required', 'boolean'],
        ]);

        $user = DB::transaction(function () use ($validatedData) {
            $user = User::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'role' => $validatedData['role'],
                'actived' => $validatedData['actived'],
            ]);

            match ($user->role) {
                UserRole::Client => $user->client()->create(['contact' => $validatedData['contact'], 'birth_date' => $validatedData['birth_date']]),
                UserRole::Barber => $user->barber()->create(['bio' => $validatedData['bio']]),
            };

            return $user;
        });

        $user->load(['client', 'barber']);

        $token = $user->createToken('api-token')->plainTextToken;

        $user->remember_token = $token;

        $user->save();

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user,
            'token' => $token
        ], 201);
    }
}
