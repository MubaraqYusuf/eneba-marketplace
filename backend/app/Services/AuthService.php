<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Register and login. Passwords are hashed, tokens are Sanctum
 * personal access tokens. The token is returned once at login and
 * the frontend sends it back as a Bearer token.
 */
class AuthService
{
    /** @return array{user: User, token: string} */
    public function register(string $name, string $email, string $password): array
    {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        return ['user' => $user, 'token' => $user->createToken('web')->plainTextToken];
    }

    /** @return array{user: User, token: string} */
    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();
        if (! $user || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['These credentials do not match our records.'],
            ]);
        }

        return ['user' => $user, 'token' => $user->createToken('web')->plainTextToken];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}
