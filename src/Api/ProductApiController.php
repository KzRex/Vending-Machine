<?php

namespace App\Api;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Route;
use App\Core\Validator;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\JwtService;

/**
 * Product API Controller
 * 
 * RESTful API for products with JWT authentication
 */
class ProductApiController
{
    private Product $productModel;
    private Transaction $transactionModel;
    private JwtService $jwtService;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->transactionModel = new Transaction();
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
     * Get authenticated user from token
     */
    private function getAuthenticatedUser(): ?array
    {
        $token = JwtService::extractToken();
        
        if (!$token) {
            return null;
        }

        $payload = $this->jwtService->validate($token);
        
        return $payload ? [
            'id' => $payload['user_id'] ?? null,
            'username' => $payload['username'] ?? null,
            'role' => $payload['role'] ?? null
        ] : null;
    }

    /**
     * Check if user is admin
     */
    private function requireAdmin(): bool
    {
        $user = $this->getAuthenticatedUser();
        
        if (!$user || $user['role'] !== 'admin') {
            $this->json([
                'success' => false,
                'error' => 'Unauthorized. Admin access required.'
            ], 403);
            return false;
        }
        
        return true;
    }

    /**
     * Check if user is authenticated
     */
    private function requireAuth(): ?array
    {
        $user = $this->getAuthenticatedUser();
        
        if (!$user) {
            $this->json([
                'success' => false,
                'error' => 'Unauthorized. Authentication required.'
            ], 401);
            return null;
        }
        
        return $user;
    }

    /**
     * GET /api/products - List all products
     */
    #[Route('GET', '/api/products')]
    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = min(100, max(1, (int)($_GET['per_page'] ?? 10)));
        $sortBy = $_GET['sort'] ?? 'name';
        $sortOrder = $_GET['order'] ?? 'ASC';

        $products = $this->productModel->getPaginated($page, $perPage, $sortBy, $sortOrder);
        $totalProducts = $this->productModel->getTotalCount();
        $totalPages = max(1, ceil($totalProducts / $perPage));

        $this->json([
            'success' => true,
            'data' => $products,
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total_products' => $totalProducts,
                'total_pages' => $totalPages
            ]
        ]);
    }

    /**
     * GET /api/products/{id} - Get a single product
     */
    #[Route('GET', '/api/products/{id}')]
    public function show(string $id): void
    {
        // Convert string ID to integer
        $id = (int)$id;
        
        $product = $this->productModel->find($id);

        if (!$product) {
            $this->json([
                'success' => false,
                'error' => 'Product not found'
            ], 404);
            return;
        }

        $this->json([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * POST /api/products - Create a new product (Admin only)
     */
    #[Route('POST', '/api/products')]
    public function store(): void
    {
        if (!$this->requireAdmin()) {
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        // Validate input
        $validator = Validator::make($input, [
            'name' => ['required'],
            'price' => ['required', 'numeric', 'positive'],
            'quantity_available' => ['required', 'integer', 'nonnegative']
        ]);

        if (!$validator->validate()) {
            $this->json([
                'success' => false,
                'errors' => $validator->getErrors()
            ], 422);
            return;
        }

        $id = $this->productModel->create([
            'name' => htmlspecialchars(trim($input['name'])),
            'price' => (float)$input['price'],
            'quantity_available' => (int)$input['quantity_available']
        ]);

        $product = $this->productModel->find($id);

        $this->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    /**
     * PUT /api/products/{id} - Update a product (Admin only)
     */
    #[Route('PUT', '/api/products/{id}')]
    public function update(string $id): void
    {
        // Convert string ID to integer
        $id = (int)$id;
        
        if (!$this->requireAdmin()) {
            return;
        }

        $product = $this->productModel->find($id);

        if (!$product) {
            $this->json([
                'success' => false,
                'error' => 'Product not found'
            ], 404);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        // Validate input
        $validator = Validator::make($input, [
            'name' => ['required'],
            'price' => ['required', 'numeric', 'positive'],
            'quantity_available' => ['required', 'integer', 'nonnegative']
        ]);

        if (!$validator->validate()) {
            $this->json([
                'success' => false,
                'errors' => $validator->getErrors()
            ], 422);
            return;
        }

        $this->productModel->update($id, [
            'name' => htmlspecialchars(trim($input['name'])),
            'price' => (float)$input['price'],
            'quantity_available' => (int)$input['quantity_available']
        ]);

        $product = $this->productModel->find($id);

        $this->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product
        ]);
    }

    /**
     * DELETE /api/products/{id} - Delete a product (Admin only)
     */
    #[Route('DELETE', '/api/products/{id}')]
    public function destroy(string $id): void
    {
        // Convert string ID to integer
        $id = (int)$id;
        
        if (!$this->requireAdmin()) {
            return;
        }

        $product = $this->productModel->find($id);

        if (!$product) {
            $this->json([
                'success' => false,
                'error' => 'Product not found'
            ], 404);
            return;
        }

        $this->productModel->delete($id);

        $this->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    }

    /**
     * POST /api/products/{id}/purchase - Purchase a product
     */
    #[Route('POST', '/api/products/{id}/purchase')]
    public function purchase(string $id): void
    {
        // Convert string ID to integer
        $id = (int)$id;
        
        $user = $this->requireAuth();
        if (!$user) {
            return;
        }

        $product = $this->productModel->find($id);

        if (!$product) {
            $this->json([
                'success' => false,
                'error' => 'Product not found'
            ], 404);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $quantity = max(1, (int)($input['quantity'] ?? 1));

        // Check stock
        if (!$this->productModel->isAvailable($id, $quantity)) {
            $this->json([
                'success' => false,
                'error' => 'Insufficient stock available'
            ], 400);
            return;
        }

        // Begin transaction
        $db = Database::getInstance();
        $db->beginTransaction();

        try {
            // Decrease quantity
            $this->productModel->decreaseQuantity($id, $quantity);

            // Calculate total
            $totalPrice = $product['price'] * $quantity;

            // Create transaction record
            $this->transactionModel->createTransaction([
                'user_id' => $user['id'],
                'product_id' => $id,
                'quantity' => $quantity,
                'total_price' => $totalPrice
            ]);

            $db->commit();

            $this->json([
                'success' => true,
                'message' => 'Purchase successful',
                'data' => [
                    'product' => $product['name'],
                    'quantity' => $quantity,
                    'total_price' => $totalPrice,
                    'currency' => 'USD'
                ]
            ]);
        } catch (\Exception $e) {
            $db->rollback();
            
            $this->json([
                'success' => false,
                'error' => 'Purchase failed. Please try again.'
            ], 500);
        }
    }
}
