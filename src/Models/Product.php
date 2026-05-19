<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Product Model
 * 
 * Represents a product in the vending machine
 */
class Product extends Model
{
    protected string $table = 'products';

    /**
     * Get products with pagination
     */
    public function getPaginated(int $page = 1, int $perPage = 10, string $sortBy = 'name', string $sortOrder = 'ASC'): array
    {
        $offset = ($page - 1) * $perPage;
        
        // Validate sort column
        $allowedSorts = ['name', 'price', 'quantity_available', 'created_at'];
        $sortBy = in_array($sortBy, $allowedSorts) ? $sortBy : 'name';
        
        // Validate sort order
        $sortOrder = strtoupper($sortOrder) === 'DESC' ? 'DESC' : 'ASC';
        
        $sql = "SELECT * FROM {$this->table} ORDER BY {$sortBy} {$sortOrder} LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Search products by name
     */
    public function search(string $query): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE name LIKE :query";
        return $this->db->fetchAll($sql, ['query' => "%{$query}%"]);
    }

    /**
     * Update product quantity
     */
    public function updateQuantity(int $id, int $quantity): bool
    {
        $sql = "UPDATE {$this->table} SET quantity_available = :quantity WHERE id = :id";
        return $this->db->execute($sql, ['quantity' => $quantity, 'id' => $id])->rowCount() > 0;
    }

    /**
     * Decrease quantity (for purchases)
     */
    public function decreaseQuantity(int $id, int $amount = 1): bool
    {
        $product = $this->find($id);
        
        if (!$product || $product['quantity_available'] < $amount) {
            return false;
        }
        
        $newQuantity = $product['quantity_available'] - $amount;
        return $this->updateQuantity($id, $newQuantity);
    }

    /**
     * Check if product is available
     */
    public function isAvailable(int $id, int $quantity = 1): bool
    {
        $product = $this->find($id);
        return $product && $product['quantity_available'] >= $quantity;
    }

    /**
     * Get total products count
     */
    public function getTotalCount(): int
    {
        return $this->count();
    }

    /**
     * Get low stock products
     */
    public function getLowStock(int $threshold = 10): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE quantity_available < :threshold ORDER BY quantity_available ASC";
        return $this->db->fetchAll($sql, ['threshold' => $threshold]);
    }

    /**
     * Create a new product
     */
    public function create(array $data): int
    {
        return $this->insert([
            'name' => $data['name'],
            'price' => $data['price'],
            'quantity_available' => $data['quantity_available']
        ]);
    }
}
