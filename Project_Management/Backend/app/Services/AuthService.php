<?php

namespace App\Services;

use App\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function login(array $credentials)
    {
        $user = $this->userRepository->findByUsername($credentials['username']);

        if (!$user || !Hash::check($credentials['password'], $user->password_hash)) {
            return null;
        }

        if (!$user->is_active) {
            throw new \Exception('Account is deactivated');
        }

        $token = JWTAuth::fromUser($user);

        return [
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'role' => $user->role
            ]
        ];
    }

    public function register(array $data)
    {
        $data['password_hash'] = Hash::make($data['password']);
        unset($data['password']);

        return $this->userRepository->create($data);
    }

    public function logout($token)
    {
        JWTAuth::invalidate($token);
        return true;
    }
}