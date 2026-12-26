<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        // Check the resolved connection before Laravel initializes RefreshDatabase.
        self::assertIsolated($app->environment(), $app['db']->connection()->getDatabaseName());

        return $app;
    }

    public static function assertIsolated(string $environment, string $database): void
    {
        if ($environment !== 'testing' ||
            !preg_match('/^(?:kk|kajiankami)_(?:test|testing|audit|regression|finalqa|ci)(?:_[a-z0-9_]+)?$/D', $database)) {
            throw new \RuntimeException('Pest requires APP_ENV=testing and an isolated database such as kk_test.');
        }
    }
}
