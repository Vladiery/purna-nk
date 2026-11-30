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
        parent::setUp();

        if (Schema::hasTable(config('permission.table_names.roles'))) {
            $this->seed(RolePermissionSeeder::class);
        }
    }
}
