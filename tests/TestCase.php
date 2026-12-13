<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        $environment = (string) ($_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? getenv('APP_ENV'));
        $database = (string) ($_ENV['DB_DATABASE'] ?? $_SERVER['DB_DATABASE'] ?? getenv('DB_DATABASE'));

        if ($environment !== 'testing') {
            throw new \RuntimeException('The test suite may only run in the testing environment.');
        }

        $this->assertSafeTestDatabase($database);

        parent::setUp();

        if (! $this->app->environment('testing')) {
            throw new \RuntimeException('The test suite may only run in the testing environment.');
        }

        $database = (string) config('database.connections.'.config('database.default').'.database');

        $this->assertSafeTestDatabase($database);
    }

    private function assertSafeTestDatabase(string $database): void
    {
        if ($database === '' || ! str_contains(strtolower($database), 'test')) {
            throw new \RuntimeException(
                "Unsafe test database [{$database}]. The database name must contain 'test'."
            );
        }
    }
}
