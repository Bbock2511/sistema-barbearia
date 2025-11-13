<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request) {
        
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if(!Auth::attempt($request->only('email', 'password'))) {

            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        // $user = $request->user();
        $user = User::where('email', $request['email'])->firstOrFail();

        $token = $user->createToken('api-token')->plainTextToken;

        $user->remember_token = $token;

        $user->save();

        return response()->json([
            'message' => 'Login Successful',
            'user' => $user,
            'token' => $token,
        ], 200);
    }
}
