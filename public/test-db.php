<?php
/**
 * Database Connection Test
 * 
 * Run this script to test your database connection
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

$config = require __DIR__ . '/../config/database.php';

echo "<h2>Database Connection Test</h2>";
echo "<pre>";
echo "Host: " . $config['host'] . "\n";
echo "Database: " . $config['dbname'] . "\n";
echo "Username: " . $config['username'] . "\n";
echo "Password: " . (empty($config['password']) ? "(empty)" : "***set***") . "\n";
echo "</pre>";

try {
    $dsn = sprintf(
        "mysql:host=%s;dbname=%s;charset=%s",
        $config['host'],
        $config['dbname'],
        $config['charset']
    );
    
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
    
    echo "<div style='color: green; font-weight: bold;'>✓ Database connection successful!</div>";
    
    // Check if tables exist
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "<div style='color: orange;'>⚠ No tables found. You need to run the schema.sql file.</div>";
        echo "<p>Run this command in your terminal:</p>";
        echo "<code>mysql -u root -p < database/schema.sql</code>";
    } else {
        echo "<div style='color: green;'>✓ Tables found: " . implode(', ', $tables) . "</div>";
        
        // Check products
        $stmt = $pdo->query("SELECT COUNT(*) FROM products");
        $count = $stmt->fetchColumn();
        echo "<div>Products in database: $count</div>";
    }
    
} catch (PDOException $e) {
    echo "<div style='color: red; font-weight: bold;'>✗ Connection failed!</div>";
    echo "<div style='color: red;'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    
    echo "<h3>Troubleshooting:</h3>";
    echo "<ol>";
    echo "<li>Make sure MySQL is running</li>";
    echo "<li>Check your password in <code>config/database.php</code></li>";
    echo "<li>For MySQL 8.0, you may need to run this SQL command:";
    echo "<pre>ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '';</pre>";
    echo "</li>";
    echo "<li>Or create the database first:";
    echo "<pre>CREATE DATABASE vending_machine CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;</pre>";
    echo "</li>";
    echo "</ol>";
}
