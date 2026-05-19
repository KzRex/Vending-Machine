<?php
/**
 * Database Configuration
 * 
 * Configure your MySQL database connection settings here.
 */

return [
    'host' => 'sql12.freesqldatabase.com',
    'dbname' => 'sql12827472',
    'username' => 'sql12827472',
    'password' => '4Y5DzQlCbZ',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
