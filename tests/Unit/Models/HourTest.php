<?php

namespace Tests\Unit\Models;

use App\Models\Hour;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class HourTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_hour_has_correct_table_name(): void
    {
        $hour = new Hour();
        $this->assertEquals('st_hours', $hour->getTable());
    }

    public function test_hour_has_many_class_sessions(): void
    {
        $hour = new Hour();
        $relation = $hour->classSessions();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertEquals('hour_id', $relation->getForeignKeyName());
    }

    public function test_hour_has_many_attendances(): void
    {
        $hour = new Hour();
        $relation = $hour->attendances();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertEquals('hour_id', $relation->getForeignKeyName());
    }

    public function test_hour_has_fillable_fields(): void
    {
        $hour = new Hour();
        $expected = ['time_slot'];
        $this->assertEquals($expected, $hour->getFillable());
    }

    public function test_hour_soft_deletes(): void
    {
        $hour = new Hour();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($hour)
        ));
    }
}
