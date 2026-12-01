<?php

namespace Tests;

use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    /**
     * Seed the role and permission matrix so authorization middleware can resolve abilities.
     */
    protected function setUp(): void
    {
        $database = (string) (getenv('DB_DATABASE') ?: '');
        if (! str_ends_with($database, '_test')) {
            throw new \RuntimeException('Database test wajib menggunakan nama yang berakhiran _test.');
        }

        parent::setUp();

        $connectionName = config('database.default');
        $databaseConfig = config("database.connections.{$connectionName}");
        $databaseName = $databaseConfig['database'] ?? '';

        if (! empty($databaseConfig['url'])) {
            $databaseName = basename((string) parse_url($databaseConfig['url'], PHP_URL_PATH));
        }

        if (! str_ends_with((string) $databaseName, '_test')) {
            throw new \RuntimeException('Koneksi database efektif untuk test wajib berakhiran _test.');
        }

        if (Schema::hasTable(config('permission.table_names.roles'))) {
            $this->seed(RolePermissionSeeder::class);
        }
    }
}
