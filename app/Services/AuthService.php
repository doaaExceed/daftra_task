<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    /**
     * Authenticate user and create Sanctum token.
     * Returns array with user and token on success, null on invalid credentials.
     */
    public function login(string $email, string $password): ?array
    {
        if (! Auth::attempt(compact('email', 'password'))) {
            return null;
        }

        $user = Auth::user();
        $token = $user->createToken('api')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Revoke current access token for the authenticated user.
     */
    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}
