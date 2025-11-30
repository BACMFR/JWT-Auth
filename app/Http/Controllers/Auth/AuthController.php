<?php

namespace App\Http\Controllers\Auth;

use App\Services\Auth\AuthService;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    protected $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    public function register(RegisterRequest $request)
    {
        $user = $this->service->register($request->validated());
        return new UserResource($user);
    }

    public function login(LoginRequest $request)
    {
        $user = $this->service->login($request->validated());

        if(!$user){
            return response()->json(['message'=>'Invalid credentials'], 401);
        }

        return response()->json([
            'token' => $user->token,
            'user' => new UserResource($user)
        ]);
    }

    public function logout()
    {
        $this->service->logout();
        return response()->json(['message'=>'Logged out successfully']);
    }
}