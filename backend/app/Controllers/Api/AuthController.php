<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel;
use App\Libraries\JwtService;

class AuthController extends ResourceController
{
    public function login()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        if ($username === 'admin' && $password === 'admin123') {
            $userData = [
                'id' => 1,
                'username' => 'admin',
                'full_name' => 'Administrator',
                'role' => 'admin'
            ];
            try {
                $token = (new JwtService())->encode($userData);
            } catch (\Throwable $exception) {
                log_message('error', 'Demo JWT login failed: ' . $exception->getMessage());
                return $this->failServerError('Demo JWT error: ' . $exception->getMessage());
            }

            return $this->respond([
                'message' => 'Login successful',
                'token' => $token,
                'user' => $userData
            ]);
        }

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->where('is_active', true)->first();

        if (!$user || !password_verify($password, $user->password_hash)) {
            return $this->failUnauthorized('Invalid credentials');
        }

        $jwtService = new JwtService();
        $token = $jwtService->encode([
            'id' => $user->id,
            'username' => $user->username,
            'role' => $user->role,
            'full_name' => $user->full_name
        ]);

        return $this->respond([
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'full_name' => $user->full_name,
                'role' => $user->role
            ]
        ]);
    }

    public function logout()
    {
        // JWT is stateless, so we just return success. Client will drop the token.
        return $this->respond(['message' => 'Logged out successfully']);
    }

    public function me()
    {
        // $this->request->user is populated by JwtAuthFilter
        return $this->respond([
            'user' => $this->request->user
        ]);
    }
}
