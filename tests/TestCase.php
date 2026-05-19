<?php

namespace Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;

/**
 * Base Test Case
 * 
 * Provides common functionality for all tests
 */
abstract class TestCase extends BaseTestCase
{
    /**
     * Mock database connection
     */
    protected function mockDatabase(): \App\Core\Database
    {
        $mock = $this->createMock(\App\Core\Database::class);
        
        // Use reflection to set the singleton instance
        $reflection = new \ReflectionClass(\App\Core\Database::class);
        $property = $reflection->getProperty('instance');
        $property->setAccessible(true);
        $property->setValue(null, $mock);
        
        return $mock;
    }

    /**
     * Reset database singleton
     */
    protected function resetDatabaseSingleton(): void
    {
        $reflection = new \ReflectionClass(\App\Core\Database::class);
        $property = $reflection->getProperty('instance');
        $property->setAccessible(true);
        $property->setValue(null, null);
    }

    /**
     * Start session for testing
     */
    protected function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
    }

    /**
     * Destroy test session
     */
    protected function destroySession(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
