<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        if (!is_file(__DIR__.'/../.env.testing')) {
            throw new \RuntimeException(
                'Tests blocked: create .env.testing from .env.testing.example and configure the isolated test database credentials.'
            );
        }

        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        $database = $app['config']->get('database.connections.mysql');
        $safeTestDatabase = $app->environment('testing')
            && $app['config']->get('database.default') === 'mysql'
            && ($database['database'] ?? null) === 'gestion_cv_test'
            && ($database['host'] ?? null) === '127.0.0.1'
            && (string) ($database['port'] ?? '') === '3307'
            && ($database['username'] ?? null) === 'gestion_cv_test_user';

        if (!$safeTestDatabase) {
            throw new \RuntimeException(
                'Tests blocked: PHPUnit must use the isolated MySQL database gestion_cv_test with its dedicated test user.'
            );
        }

        return $app;
    }
}
