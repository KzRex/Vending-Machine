<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Route;
use App\Models\Transaction;
use App\Models\User;

/**
 * AdminController
 * 
 * Handles admin dashboard and user management
 */
class AdminController extends Controller
{
    private Transaction $transactionModel;
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->transactionModel = new Transaction();
        $this->userModel = new User();
    }

    /**
     * Admin dashboard
     */
    #[Route('GET', '/admin')]
    public function dashboard(): void
    {
        Auth::requireAdmin();

        // Get statistics
        $totalSales = $this->transactionModel->getTotalSales();
        $recentTransactions = $this->transactionModel->getPaginated(1, 10);
        $dailySales = $this->transactionModel->getDailySalesSummary(7);

        $this->render('admin/dashboard', [
            'user' => Auth::user(),
            'totalSales' => $totalSales,
            'recentTransactions' => $recentTransactions,
            'dailySales' => $dailySales
        ]);
    }

    /**
     * List all transactions
     */
    #[Route('GET', '/admin/transactions')]
    public function transactions(): void
    {
        Auth::requireAdmin();

        $page = max(1, (int)($_GET['page'] ?? 1));
        $transactions = $this->transactionModel->getPaginated($page, 20);

        $this->render('admin/transactions', [
            'user' => Auth::user(),
            'transactions' => $transactions,
            'currentPage' => $page
        ]);
    }

    /**
     * List all users
     */
    #[Route('GET', '/admin/users')]
    public function users(): void
    {
        Auth::requireAdmin();

        $users = $this->userModel->all();

        $this->render('admin/users', [
            'user' => Auth::user(),
            'users' => $users
        ]);
    }
}
