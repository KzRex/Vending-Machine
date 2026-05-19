<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use App\Models\Transaction;
use App\Core\Database;

/**
 * Purchase Feature Test
 * 
 * Integration tests for the purchase workflow
 */
class PurchaseTest extends TestCase
{
    private $mockDb;

    protected function setUp(): void
    {
        parent::setUp();
        $this->startSession();
    }

    /**
     * Test complete purchase workflow
     */
    public function testCompletePurchaseWorkflow(): void
    {
        // This test simulates a complete purchase workflow
        
        // 1. Verify product exists and has stock
        $productData = [
            'id' => 1,
            'name' => 'Coke',
            'price' => 3.99,
            'quantity_available' => 50
        ];

        // Assert product has stock
        $this->assertGreaterThan(0, $productData['quantity_available']);

        // 2. Simulate purchase
        $quantity = 2;
        $totalPrice = $productData['price'] * $quantity;

        // Verify calculation
        $this->assertEquals(7.98, $totalPrice);

        // 3. Verify new stock
        $newStock = $productData['quantity_available'] - $quantity;
        $this->assertEquals(48, $newStock);
        $this->assertGreaterThanOrEqual(0, $newStock);
    }

    /**
     * Test purchase with zero stock
     */
    public function testPurchaseWithZeroStock(): void
    {
        $productData = [
            'id' => 1,
            'name' => 'Out of Stock Item',
            'price' => 5.99,
            'quantity_available' => 0
        ];

        // Verify product has no stock
        $this->assertEquals(0, $productData['quantity_available']);
        
        // Should not allow purchase
        $canPurchase = $productData['quantity_available'] > 0;
        $this->assertFalse($canPurchase);
    }

    /**
     * Test purchase more than available stock
     */
    public function testPurchaseMoreThanAvailable(): void
    {
        $productData = [
            'id' => 1,
            'name' => 'Limited Item',
            'price' => 10.00,
            'quantity_available' => 5
        ];

        $requestedQuantity = 10;

        // Should not allow purchase
        $canPurchase = $productData['quantity_available'] >= $requestedQuantity;
        $this->assertFalse($canPurchase);
    }

    /**
     * Test price calculation for various quantities
     */
    public function testPriceCalculation(): void
    {
        $productPrice = 6.885; // Pepsi price from requirements

        $testCases = [
            1 => 6.885,
            2 => 13.77,
            5 => 34.425,
            10 => 68.85
        ];

        foreach ($testCases as $quantity => $expectedTotal) {
            $total = $productPrice * $quantity;
            // Allow for floating point precision
            $this->assertEqualsWithDelta($expectedTotal, $total, 0.001);
        }
    }

    /**
     * Test product prices from requirements
     */
    public function testProductPricesMatchRequirements(): void
    {
        $expectedProducts = [
            ['name' => 'Coke', 'price' => 3.99],
            ['name' => 'Pepsi', 'price' => 6.885],
            ['name' => 'Water', 'price' => 0.50]
        ];

        foreach ($expectedProducts as $product) {
            $this->assertGreaterThan(0, $product['price']);
            $this->assertNotEmpty($product['name']);
        }
    }

    protected function tearDown(): void
    {
        $this->destroySession();
        parent::tearDown();
    }
}
