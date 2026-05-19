<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Route;
use App\Core\Validator;
use App\Models\User;

/**
 * AuthController
 * 
 * Handles user authentication (login, logout, register)
 */
class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    /**
     * Show login form
     */
    #[Route('GET', '/login')]
    public function loginForm(): void
    {
        // If already logged in, redirect to products
        if (Auth::check()) {
            $this->redirect('/products');
            return;
        }

        $this->render('auth/login', [
            'errors' => [],
            'old' => []
        ]);
    }

    /**
     * Handle login
     */
    #[Route('POST', '/login')]
    public function login(): void
    {
        $data = $this->getPostData();
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';

        // Validate input
        $validator = Validator::make($data, [
            'username' => ['required'],
            'password' => ['required']
        ]);

        if (!$validator->validate()) {
            $this->render('auth/login', [
                'errors' => $validator->getErrors(),
                'old' => $data
            ]);
            return;
        }

        // Attempt authentication
        if (Auth::attempt($username, $password)) {
            $this->setFlash('success', 'Welcome back!');
            $this->redirect('/products');
            return;
        }

        // Authentication failed
        $this->render('auth/login', [
            'errors' => ['general' => ['Invalid username or password.']],
            'old' => $data
        ]);
    }

    /**
     * Show registration form
     */
    #[Route('GET', '/register')]
    public function registerForm(): void
    {
        // If already logged in, redirect to products
        if (Auth::check()) {
            $this->redirect('/products');
            return;
        }

        $this->render('auth/register', [
            'errors' => [],
            'old' => []
        ]);
    }

    /**
     * Handle registration
     */
    #[Route('POST', '/register')]
    public function register(): void
    {
        $data = $this->getPostData();

        // Validate input
        $validator = Validator::make($data, [
            'username' => ['required', 'min:3', 'max:50'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
            'password_confirm' => ['required']
        ]);

        if (!$validator->validate()) {
            $this->render('auth/register', [
                'errors' => $validator->getErrors(),
                'old' => $data
            ]);
            return;
        }

        // Check password confirmation
        if ($data['password'] !== $data['password_confirm']) {
            $this->render('auth/register', [
                'errors' => ['password_confirm' => ['Passwords do not match.']],
                'old' => $data
            ]);
            return;
        }

        // Check if username exists
        if ($this->userModel->usernameExists($data['username'])) {
            $this->render('auth/register', [
                'errors' => ['username' => ['Username already exists.']],
                'old' => $data
            ]);
            return;
        }

        // Check if email exists
        if ($this->userModel->emailExists($data['email'])) {
            $this->render('auth/register', [
                'errors' => ['email' => ['Email already exists.']],
                'old' => $data
            ]);
            return;
        }

        // Create user
        $this->userModel->createUser([
            'username' => $this->sanitize($data['username']),
            'email' => $this->sanitize($data['email']),
            'password' => Auth::hashPassword($data['password']),
            'role' => 'user'
        ]);

        $this->setFlash('success', 'Registration successful! Please login.');
        $this->redirect('/login');
    }

    /**
     * Handle logout
     */
    #[Route('GET', '/logout')]
    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }
}
