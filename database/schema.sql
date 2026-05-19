-- Vending Machine Database Schema
-- Created for PHP Application

-- Create database
CREATE DATABASE IF NOT EXISTS vending_machine CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vending_machine;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity_available INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_price (price)
) ENGINE=InnoDB;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- Transactions table
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_product_id (product_id),
    INDEX idx_transaction_date (transaction_date)
) ENGINE=InnoDB;

-- Insert default products
INSERT INTO products (name, price, quantity_available) VALUES
    ('Coke', 3.99, 50),
    ('Pepsi', 6.885, 50),
    ('Water', 0.50, 100);

-- Insert default admin user (password: admin123)
-- Password hash generated with PASSWORD_BCRYPT
INSERT INTO users (username, email, password, role) VALUES
    ('admin', 'admin@vendingmachine.com', '$2y$12$i7UNOs7.nckf/chhr4mgyeTSpvpcMlwIdotN8SuGCJvi7JhSPnTJe', 'admin');

-- Insert sample regular user (password: user123)
INSERT INTO users (username, email, password, role) VALUES
    ('user', 'user@vendingmachine.com', '$2y$12$oIDXQ4UM8PLyqF9MmkCTduZTQljoEiVlKvnPvizy.0m3Efb6hP7D.', 'user');

-- Insert new admin user (username: kzadmin, password: kzadmin)
INSERT INTO users (username, email, password, role) VALUES
    ('kzadmin', 'kzadmin@vendingmachine.com', '$2y$12$j2H6w3o3wMHGwVVHOQ.8.O7O.K9V3VdnuSlr8Hxa5Vi1PwDu3OEA2', 'admin');
