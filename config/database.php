<?php
/**
 * Database Configuration
 * 
 * Configure your MySQL database connection settings here.
 */

return [
    'host' => 'localhost',
    'dbname' => 'vending_machine',
    'username' => 'root',
    'password' => 'kzroot',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
