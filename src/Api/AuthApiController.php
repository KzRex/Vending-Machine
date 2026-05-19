<?php

namespace App\Api;

use App\Core\Auth;
use App\Core\Route;
use App\Core\Validator;
use App\Models\User;
use App\Services\JwtService;

/**
 * Authentication API Controller
 * 
 * Handles user authentication via API with JWT tokens
 */
class AuthApiController
{
    private User $userModel;
    private JwtService $jwtService;

    public function __construct()
    {
        $this->userModel = new User();
        $this->jwtService = new JwtService();
    }

    /**
     * Send JSON response
     */
    private function json($data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * POST /api/auth/login - Authenticate user and get JWT token
     */
    #[Route('POST', '/api/auth/login')]
    public function login(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';

        // Find user
        $user = $this->userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->json([
                'success' => false,
                'error' => 'Invalid credentials'
            ], 401);
            return;
        }

        // Generate JWT token
        $token = $this->jwtService->generate([
            'user_id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role']
        ]);

        $this->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ],
                'token' => $token,
                'token_type' => 'Bearer'
            ]
        ]);
    }

    /**
     * POST /api/auth/register - Register a new user
     */
    #[Route('POST', '/api/auth/register')]
    public function register(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);

        // Validate input
        $validator = Validator::make($input, [
            'username' => ['required', 'min:3', 'max:50'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6']
        ]);

        if (!$validator->validate()) {
            $this->json([
                'success' => false,
                'errors' => $validator->getErrors()
            ], 422);
            return;
        }

        // Check if username exists
        if ($this->userModel->usernameExists($input['username'])) {
            $this->json([
                'success' => false,
                'errors' => ['username' => ['Username already exists']]
            ], 422);
            return;
        }

        // Check if email exists
        if ($this->userModel->emailExists($input['email'])) {
            $this->json([
                'success' => false,
                'errors' => ['email' => ['Email already exists']]
            ], 422);
            return;
        }

        // Create user
        $id = $this->userModel->createUser([
            'username' => $input['username'],
            'email' => $input['email'],
            'password' => Auth::hashPassword($input['password']),
            'role' => 'user'
        ]);

        $user = $this->userModel->find($id);

        // Generate JWT token
        $token = $this->jwtService->generate([
            'user_id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role']
        ]);

        $this->json([
            'success' => true,
            'message' => 'Registration successful',
            'data' => [
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ],
                'token' => $token,
                'token_type' => 'Bearer'
            ]
        ], 201);
    }

    /**
     * GET /api/auth/me - Get current user info
     */
    #[Route('GET', '/api/auth/me')]
    public function me(): void
    {
        $token = JwtService::extractToken();
        
        if (!$token) {
            $this->json([
                'success' => false,
                'error' => 'No token provided'
            ], 401);
            return;
        }

        $payload = $this->jwtService->validate($token);
        
        if (!$payload) {
            $this->json([
                'success' => false,
                'error' => 'Invalid or expired token'
            ], 401);
            return;
        }

        $this->json([
            'success' => true,
            'data' => [
                'id' => $payload['user_id'],
                'username' => $payload['username'],
                'email' => $payload['email'],
                'role' => $payload['role']
            ]
        ]);
    }

    /**
     * POST /api/auth/refresh - Refresh JWT token
     */
    #[Route('POST', '/api/auth/refresh')]
    public function refresh(): void
    {
        $token = JwtService::extractToken();
        
        if (!$token) {
            $this->json([
                'success' => false,
                'error' => 'No token provided'
            ], 401);
            return;
        }

        $payload = $this->jwtService->validate($token);
        
        if (!$payload) {
            $this->json([
                'success' => false,
                'error' => 'Invalid or expired token'
            ], 401);
            return;
        }

        // Generate new token
        $newToken = $this->jwtService->generate([
            'user_id' => $payload['user_id'],
            'username' => $payload['username'],
            'email' => $payload['email'],
            'role' => $payload['role']
        ]);

        $this->json([
            'success' => true,
            'data' => [
                'token' => $newToken,
                'token_type' => 'Bearer'
            ]
        ]);
    }
}
