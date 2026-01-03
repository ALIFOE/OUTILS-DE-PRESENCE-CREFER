<?php

namespace Tests\Unit\Models;

use App\Models\Setting;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class SettingTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_setting_has_correct_table_name(): void
    {
        $setting = new Setting();
        $this->assertEquals('st_settings', $setting->getTable());
    }

    public function test_setting_has_fillable_fields(): void
    {
        $setting = new Setting();
        $expected = ['key', 'value'];
        $this->assertEquals($expected, $setting->getFillable());
    }

    public function test_setting_has_no_foreign_keys(): void
    {
        $setting = new Setting();
        // Settings is a singleton configuration model with no relationships
        $this->assertTrue(method_exists($setting, 'getFillable'));
        $this->assertFalse(method_exists($setting, 'belongsTo'));
    }

    public function test_setting_soft_deletes(): void
    {
        $setting = new Setting();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($setting)
        ));
    }
}
