<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * RefreshDatabase wipes whatever database it connects to, and a cached
     * config ignores phpunit.xml. Stop before that can reach real data.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $connection = $app['db']->connection();
        $target = $connection->getConfig('host').':'.$connection->getConfig('port').'/'.$connection->getDatabaseName();

        if ($target !== '127.0.0.1:3307/foodbridge_test') {
            throw new RuntimeException("Tests refused to run against [{$target}]. Run: php artisan config:clear");
        }

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Tests do not need "npm run build" first.
        $this->withoutVite();
    }
}
