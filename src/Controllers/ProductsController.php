<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Route;
use App\Core\Validator;
use App\Models\Product;
use App\Models\Transaction;

/**
 * ProductsController
 * 
 * Handles CRUD operations for products and purchase process
 */
class ProductsController extends Controller
{
    private Product $productModel;
    private Transaction $transactionModel;

    public function __construct()
    {
        parent::__construct();
        $this->productModel = new Product();
        $this->transactionModel = new Transaction();
    }

    /**
     * List all products with pagination and sorting
     */
    #[Route('GET', '/products')]
    public function index(): void
    {
        // Get pagination parameters
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = (int)($_GET['per_page'] ?? 10);
        $sortBy = $_GET['sort'] ?? 'name';
        $sortOrder = $_GET['order'] ?? 'ASC';

        // Validate sort order
        if (!in_array(strtoupper($sortOrder), ['ASC', 'DESC'])) {
            $sortOrder = 'ASC';
        }

        // Get products
        $products = $this->productModel->getPaginated($page, $perPage, $sortBy, $sortOrder);
        $totalProducts = $this->productModel->getTotalCount();
        $totalPages = max(1, ceil($totalProducts / $perPage));

        $this->render('products/index', [
            'products' => $products,
            'currentPage' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'user' => Auth::user()
        ]);
    }

    /**
     * Show a single product
     */
    #[Route('GET', '/products/{id}')]
    public function show(string $id): void
    {
        // Convert string ID to integer
        $id = (int)$id;
        
        $product = $this->productModel->find($id);

        if (!$product) {
            http_response_code(404);
            echo "Product not found";
            return;
        }

        $this->render('products/show', [
            'product' => $product,
            'user' => Auth::user()
        ]);
    }

    /**
     * Show the create product form (Admin only)
     */
    #[Route('GET', '/products/create')]
    public function create(): void
    {
        Auth::requireAdmin();

        $this->render('products/create', [
            'user' => Auth::user(),
            'errors' => [],
            'old' => []
        ]);
    }

    /**
     * Store a new product (Admin only)
     */
    #[Route('POST', '/products')]
    public function store(): void
    {
        Auth::requireAdmin();

        $data = $this->getPostData();
        
        // Validate input
        $validator = Validator::make($data, [
            'name' => ['required'],
            'price' => ['required', 'numeric', 'positive'],
            'quantity_available' => ['required', 'integer', 'nonnegative']
        ]);

        if (!$validator->validate()) {
            $this->render('products/create', [
                'user' => Auth::user(),
                'errors' => $validator->getErrors(),
                'old' => $data
            ]);
            return;
        }

        // Create product
        $this->productModel->create([
            'name' => $this->sanitize($data['name']),
            'price' => (float)$data['price'],
            'quantity_available' => (int)$data['quantity_available']
        ]);

        $this->setFlash('success', 'Product created successfully.');
        $this->redirect('/products');
    }

    /**
     * Show the edit product form (Admin only)
     */
    #[Route('GET', '/products/{id}/edit')]
    public function edit(string $id): void
    {
        Auth::requireAdmin();
        
        // Convert string ID to integer
        $id = (int)$id;

        $product = $this->productModel->find($id);

        if (!$product) {
            http_response_code(404);
            echo "Product not found";
            return;
        }

        $this->render('products/edit', [
            'product' => $product,
            'user' => Auth::user(),
            'errors' => [],
            'old' => []
        ]);
    }

    /**
     * Update a product (Admin only)
     */
    #[Route('POST', '/products/{id}')]
    public function update(string $id): void
    {
        Auth::requireAdmin();
        
        // Convert string ID to integer
        $id = (int)$id;

        $product = $this->productModel->find($id);

        if (!$product) {
            http_response_code(404);
            echo "Product not found";
            return;
        }

        $data = $this->getPostData();

        // Validate input
        $validator = Validator::make($data, [
            'name' => ['required'],
            'price' => ['required', 'numeric', 'positive'],
            'quantity_available' => ['required', 'integer', 'nonnegative']
        ]);

        if (!$validator->validate()) {
            $this->render('products/edit', [
                'product' => $product,
                'user' => Auth::user(),
                'errors' => $validator->getErrors(),
                'old' => $data
            ]);
            return;
        }

        // Update product
        $this->productModel->update($id, [
            'name' => $this->sanitize($data['name']),
            'price' => (float)$data['price'],
            'quantity_available' => (int)$data['quantity_available']
        ]);

        $this->setFlash('success', 'Product updated successfully.');
        $this->redirect('/products');
    }

    /**
     * Delete a product (Admin only)
     */
    #[Route('POST', '/products/{id}/delete')]
    public function destroy(string $id): void
    {
        Auth::requireAdmin();
        
        // Convert string ID to integer
        $id = (int)$id;

        $product = $this->productModel->find($id);

        if (!$product) {
            http_response_code(404);
            echo "Product not found";
            return;
        }

        $this->productModel->delete($id);

        $this->setFlash('success', 'Product deleted successfully.');
        $this->redirect('/products');
    }

    /**
     * Show purchase form for a product
     */
    #[Route('GET', '/products/{id}/purchase')]
    public function purchaseForm(string $id): void
    {
        Auth::requireAuth();
        
        // Convert string ID to integer
        $id = (int)$id;

        $product = $this->productModel->find($id);

        if (!$product) {
            http_response_code(404);
            echo "Product not found";
            return;
        }

        if ($product['quantity_available'] <= 0) {
            $this->setFlash('error', 'Product is out of stock.');
            $this->redirect('/products');
            return;
        }

        $this->render('products/purchase', [
            'product' => $product,
            'user' => Auth::user(),
            'errors' => [],
            'old' => []
        ]);
    }

    /**
     * Process a product purchase
     * 
     * This is an attribute-routed endpoint for SEO-friendly URLs
     */
    #[Route('POST', '/products/{id}/purchase')]
    public function purchase(string $id): void
    {
        Auth::requireAuth();
        
        // Convert string ID to integer
        $id = (int)$id;

        $product = $this->productModel->find($id);

        if (!$product) {
            http_response_code(404);
            echo "Product not found";
            return;
        }

        $data = $this->getPostData();
        $quantity = max(1, (int)($data['quantity'] ?? 1));

        // Validate quantity
        if ($quantity <= 0) {
            $this->render('products/purchase', [
                'product' => $product,
                'user' => Auth::user(),
                'errors' => ['quantity' => ['Quantity must be at least 1.']],
                'old' => $data
            ]);
            return;
        }

        // Check if enough stock is available
        if (!$this->productModel->isAvailable($id, $quantity)) {
            $this->render('products/purchase', [
                'product' => $product,
                'user' => Auth::user(),
                'errors' => ['quantity' => ['Insufficient stock available.']],
                'old' => $data
            ]);
            return;
        }

        // Begin transaction
        $this->db->beginTransaction();

        try {
            // Decrease product quantity
            $this->productModel->decreaseQuantity($id, $quantity);

            // Calculate total price
            $totalPrice = $product['price'] * $quantity;

            // Create transaction record
            $this->transactionModel->createTransaction([
                'user_id' => Auth::user()['id'],
                'product_id' => $id,
                'quantity' => $quantity,
                'total_price' => $totalPrice
            ]);

            $this->db->commit();

            $this->setFlash('success', "Purchase successful! You bought {$quantity} {$product['name']}(s) for $" . number_format($totalPrice, 2));
            $this->redirect('/products');

        } catch (\Exception $e) {
            $this->db->rollback();
            
            $this->render('products/purchase', [
                'product' => $product,
                'user' => Auth::user(),
                'errors' => ['general' => ['An error occurred during purchase. Please try again.']],
                'old' => $data
            ]);
        }
    }

    /**
     * Search products
     */
    #[Route('GET', '/products/search')]
    public function search(): void
    {
        $query = $_GET['q'] ?? '';
        $products = [];

        if (!empty($query)) {
            $products = $this->productModel->search($query);
        }

        $this->render('products/search', [
            'products' => $products,
            'query' => $query,
            'user' => Auth::user()
        ]);
    }
}
