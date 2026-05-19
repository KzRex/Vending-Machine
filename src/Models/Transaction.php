<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

/**
 * Transaction Model
 * 
 * Represents a purchase transaction
 */
class Transaction extends Model
{
    protected string $table = 'transactions';

    /**
     * Create a new transaction
     */
    public function createTransaction(array $data): int
    {
        return $this->insert([
            'user_id' => $data['user_id'],
            'product_id' => $data['product_id'],
            'quantity' => $data['quantity'],
            'total_price' => $data['total_price']
        ]);
    }

    /**
     * Get transactions for a user
     */
    public function getByUser(int $userId): array
    {
        $sql = "SELECT t.*, p.name as product_name 
                FROM {$this->table} t 
                JOIN products p ON t.product_id = p.id 
                WHERE t.user_id = :user_id 
                ORDER BY t.transaction_date DESC";
        return $this->db->fetchAll($sql, ['user_id' => $userId]);
    }

    /**
     * Get transactions for a product
     */
    public function getByProduct(int $productId): array
    {
        $sql = "SELECT t.*, u.username 
                FROM {$this->table} t 
                JOIN users u ON t.user_id = u.id 
                WHERE t.product_id = :product_id 
                ORDER BY t.transaction_date DESC";
        return $this->db->fetchAll($sql, ['product_id' => $productId]);
    }

    /**
     * Get all transactions with details
     */
    public function getAllWithDetails(): array
    {
        $sql = "SELECT t.*, p.name as product_name, u.username 
                FROM {$this->table} t 
                JOIN products p ON t.product_id = p.id 
                JOIN users u ON t.user_id = u.id 
                ORDER BY t.transaction_date DESC";
        return $this->db->fetchAll($sql);
    }

    /**
     * Get paginated transactions
     */
    public function getPaginated(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT t.*, p.name as product_name, u.username 
                FROM {$this->table} t 
                JOIN products p ON t.product_id = p.id 
                JOIN users u ON t.user_id = u.id 
                ORDER BY t.transaction_date DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Get total sales amount
     */
    public function getTotalSales(): float
    {
        $result = $this->db->fetchOne("SELECT SUM(total_price) as total FROM {$this->table}");
        return (float) ($result['total'] ?? 0);
    }

    /**
     * Get sales by date range
     */
    public function getSalesByDateRange(string $startDate, string $endDate): array
    {
        $sql = "SELECT t.*, p.name as product_name, u.username 
                FROM {$this->table} t 
                JOIN products p ON t.product_id = p.id 
                JOIN users u ON t.user_id = u.id 
                WHERE DATE(t.transaction_date) BETWEEN :start_date AND :end_date 
                ORDER BY t.transaction_date DESC";
        
        return $this->db->fetchAll($sql, [
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }

    /**
     * Get daily sales summary
     */
    public function getDailySalesSummary(int $days = 30): array
    {
        $sql = "SELECT DATE(transaction_date) as date, 
                       COUNT(*) as transaction_count, 
                       SUM(total_price) as total_sales 
                FROM {$this->table} 
                WHERE transaction_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY) 
                GROUP BY DATE(transaction_date) 
                ORDER BY date DESC";
        
        return $this->db->fetchAll($sql, ['days' => $days]);
    }
}
