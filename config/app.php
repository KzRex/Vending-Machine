<?php
/**
 * Application Configuration
 */

return [
    'app_name' => 'Vending Machine',
    'base_url' => 'http://localhost:8000',
    'session_name' => 'vending_machine_session',
    'jwt_secret' => 'your-secret-key-change-in-production',
    'jwt_algorithm' => 'HS256',
    'jwt_expiration' => 3600, // 1 hour
    'items_per_page' => 10,
];
