<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function register(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    public function login(array $credentials): User
    {
        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['The Username or password you entered is incorrect'],
            ]);
        }

        return Auth::user();
    }

    public function Me(): User
    {

        return Auth::user();
    }
    
    public function logout(): void
    {
        request()->user()->currentAccessToken()?->delete();
    }
}
