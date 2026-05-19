<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Controllers\ProductsController;
use App\Models\Product;
use App\Models\Transaction;
use App\Core\Database;
use App\Core\Validator;

/**
 * ProductsController Test
 * 
 * Unit tests for the ProductsController using dependency injection and mocking
 */
class ProductsControllerTest extends TestCase
{
    private ProductsController $controller;
    private $mockProduct;
    private $mockTransaction;
    private $mockDb;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock the Product model
        $this->mockProduct = $this->createMock(Product::class);
        
        // Mock the Transaction model
        $this->mockTransaction = $this->createMock(Transaction::class);
        
        // Mock the Database
        $this->mockDb = $this->createMock(Database::class);
        
        // Create controller instance
        $this->controller = new ProductsController();
        
        // Use reflection to inject mock models
        $reflection = new \ReflectionClass($this->controller);
        
        $productProperty = $reflection->getProperty('productModel');
        $productProperty->setAccessible(true);
        $productProperty->setValue($this->controller, $this->mockProduct);
        
        $transactionProperty = $reflection->getProperty('transactionModel');
        $transactionProperty->setAccessible(true);
        $transactionProperty->setValue($this->controller, $this->mockTransaction);
        
        $dbProperty = $reflection->getProperty('db');
        $dbProperty->setAccessible(true);
        $dbProperty->setValue($this->controller, $this->mockDb);
    }

    /**
     * Test product list returns products with pagination
     */
    public function testIndexReturnsProducts(): void
    {
        // Mock product data
        $products = [
            ['id' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantity_available' => 50],
            ['id' => 2, 'name' => 'Pepsi', 'price' => 6.885, 'quantity_available' => 50],
            ['id' => 3, 'name' => 'Water', 'price' => 0.50, 'quantity_available' => 100]
        ];

        // Set up mock expectations
        $this->mockProduct->expects($this->once())
            ->method('getPaginated')
            ->with(1, 10, 'name', 'ASC')
            ->willReturn($products);

        $this->mockProduct->expects($this->once())
            ->method('getTotalCount')
            ->willReturn(3);

        // Call the method
        $_GET = ['page' => 1, 'per_page' => 10, 'sort' => 'name', 'order' => 'ASC'];
        
        // Start output buffering to capture the view
        ob_start();
        $this->controller->index();
        $output = ob_get_clean();

        // Assert that the output contains product names
        $this->assertStringContainsString('Coke', $output);
        $this->assertStringContainsString('Pepsi', $output);
        $this->assertStringContainsString('Water', $output);
    }

    /**
     * Test showing a single product
     */
    public function testShowReturnsProduct(): void
    {
        $product = ['id' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantity_available' => 50];

        $this->mockProduct->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($product);

        ob_start();
        $this->controller->show(1);
        $output = ob_get_clean();

        $this->assertStringContainsString('Coke', $output);
        $this->assertStringContainsString('3.99', $output);
    }

    /**
     * Test showing non-existent product returns 404
     */
    public function testShowReturns404ForNonExistentProduct(): void
    {
        $this->mockProduct->expects($this->once())
            ->method('find')
            ->with(999)
            ->willReturn(null);

        ob_start();
        $this->controller->show(999);
        $output = ob_get_clean();

        $this->assertStringContainsString('404', $output);
    }

    /**
     * Test product creation with valid data
     */
    public function testStoreCreatesProduct(): void
    {
        $_SESSION['user'] = ['id' => 1, 'username' => 'admin', 'role' => 'admin'];
        $_POST = [
            'name' => 'New Product',
            'price' => '5.99',
            'quantity_available' => '25'
        ];

        $this->mockProduct->expects($this->once())
            ->method('create')
            ->with([
                'name' => 'New Product',
                'price' => 5.99,
                'quantity_available' => 25
            ])
            ->willReturn(4);

        $this->mockDb->method('execute')->willReturn($this->createMock(\PDOStatement::class));

        ob_start();
        $this->controller->store();
        ob_end_clean();

        // Check for redirect (can't easily test redirect, but we can verify no errors)
        $this->assertTrue(true);
    }

    /**
     * Test validation fails for negative price
     */
    public function testStoreValidationFailsForNegativePrice(): void
    {
        $_SESSION['user'] = ['id' => 1, 'username' => 'admin', 'role' => 'admin'];
        $_POST = [
            'name' => 'Invalid Product',
            'price' => '-5.99',
            'quantity_available' => '25'
        ];

        $this->mockProduct->expects($this->never())
            ->method('create');

        ob_start();
        $this->controller->store();
        $output = ob_get_clean();

        $this->assertStringContainsString('positive', strtolower($output));
    }

    /**
     * Test validation fails for negative quantity
     */
    public function testStoreValidationFailsForNegativeQuantity(): void
    {
        $_SESSION['user'] = ['id' => 1, 'username' => 'admin', 'role' => 'admin'];
        $_POST = [
            'name' => 'Invalid Product',
            'price' => '5.99',
            'quantity_available' => '-5'
        ];

        $this->mockProduct->expects($this->never())
            ->method('create');

        ob_start();
        $this->controller->store();
        $output = ob_get_clean();

        $this->assertStringContainsString('non-negative', strtolower($output));
    }

    /**
     * Test purchase with sufficient stock
     */
    public function testPurchaseWithSufficientStock(): void
    {
        $_SESSION['user'] = ['id' => 1, 'username' => 'user', 'role' => 'user'];
        
        $product = ['id' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantity_available' => 50];
        
        $this->mockProduct->method('find')->willReturn($product);
        $this->mockProduct->method('isAvailable')->willReturn(true);
        $this->mockProduct->method('decreaseQuantity')->willReturn(true);
        
        $this->mockTransaction->expects($this->once())
            ->method('createTransaction');
        
        $this->mockDb->method('beginTransaction');
        $this->mockDb->method('commit');

        $_POST = ['quantity' => 2];

        ob_start();
        $this->controller->purchase(1);
        ob_end_clean();

        $this->assertTrue(true);
    }

    /**
     * Test purchase with insufficient stock
     */
    public function testPurchaseFailsWithInsufficientStock(): void
    {
        $_SESSION['user'] = ['id' => 1, 'username' => 'user', 'role' => 'user'];
        
        $product = ['id' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantity_available' => 0];
        
        $this->mockProduct->method('find')->willReturn($product);
        $this->mockProduct->method('isAvailable')->willReturn(false);
        
        $this->mockTransaction->expects($this->never())
            ->method('createTransaction');

        $_POST = ['quantity' => 1];

        ob_start();
        $this->controller->purchase(1);
        $output = ob_get_clean();

        $this->assertStringContainsString('Insufficient stock', $output);
    }

    /**
     * Test sorting by price in descending order
     */
    public function testIndexSortsByPriceDescending(): void
    {
        $products = [
            ['id' => 2, 'name' => 'Pepsi', 'price' => 6.885, 'quantity_available' => 50],
            ['id' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantity_available' => 50],
            ['id' => 3, 'name' => 'Water', 'price' => 0.50, 'quantity_available' => 100]
        ];

        $this->mockProduct->expects($this->once())
            ->method('getPaginated')
            ->with(1, 10, 'price', 'DESC')
            ->willReturn($products);

        $this->mockProduct->method('getTotalCount')->willReturn(3);

        $_GET = ['page' => 1, 'per_page' => 10, 'sort' => 'price', 'order' => 'DESC'];

        ob_start();
        $this->controller->index();
        $output = ob_get_clean();

        $this->assertStringContainsString('Pepsi', $output);
        $this->assertStringContainsString('Coke', $output);
        $this->assertStringContainsString('Water', $output);
    }

    /**
     * Test pagination with custom per page value
     */
    public function testIndexWithCustomPerPage(): void
    {
        $this->mockProduct->expects($this->once())
            ->method('getPaginated')
            ->with(2, 25, 'name', 'ASC')
            ->willReturn([]);

        $this->mockProduct->method('getTotalCount')->willReturn(50);

        $_GET = ['page' => 2, 'per_page' => 25, 'sort' => 'name', 'order' => 'ASC'];

        ob_start();
        $this->controller->index();
        $output = ob_get_clean();

        $this->assertNotEmpty($output);
    }

    protected function tearDown(): void
    {
        $_SESSION = [];
        $_GET = [];
        $_POST = [];
        parent::tearDown();
    }
}
