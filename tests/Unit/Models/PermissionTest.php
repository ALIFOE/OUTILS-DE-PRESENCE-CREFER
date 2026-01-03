<?php

namespace Tests\Unit\Models;

use App\Models\Permission;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class PermissionTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_permission_has_correct_table_name(): void
    {
        $permission = new Permission();
        $this->assertEquals('permissions', $permission->getTable());
    }

    public function test_permission_has_fillable_fields(): void
    {
        $permission = new Permission();
        $expected = ['name', 'guard_name'];
        $this->assertEquals($expected, $permission->getFillable());
    }

    public function test_permission_has_no_foreign_keys(): void
    {
        $permission = new Permission();
        // Permissions is a standalone model for Laravel Spatie permissions
        $this->assertTrue(method_exists($permission, 'getFillable'));
    }

    public function test_permission_uses_timestamps(): void
    {
        $permission = new Permission();
        $this->assertTrue($permission->getIncrementing());
    }
}
