<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return Response::created([
            'user' => $user,
            'token' => $token
        ], __('auth.register_success'));
    }

    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return Response::unAuthorized(['email' => [__('auth.invalid_credentials')]]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return Response::success([
            'user' => $user,
            'token' => $token
        ], __('auth.login_success'));
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return Response::withoutData(__('auth.logout_success'));
    }
}
