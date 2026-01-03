<?php

namespace Tests\Unit\Models;

use App\Models\Cycle;
use App\Models\Profile;
use App\Models\ProfileAcademicYear;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class CycleTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_cycle_has_correct_table_name(): void
    {
        $cycle = new Cycle();
        $this->assertEquals('st_cycles', $cycle->getTable());
    }

    public function test_cycle_has_fillable_fields(): void
    {
        $cycle = new Cycle();
        $expected = ['name', 'start_date', 'end_date', 'description'];
        $this->assertEquals($expected, $cycle->getFillable());
    }

    public function test_cycle_has_many_profiles(): void
    {
        $cycle = new Cycle();
        $relation = $cycle->profiles();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertEquals('cycle_id', $relation->getForeignKeyName());
    }

    public function test_cycle_has_many_profile_academic_years(): void
    {
        $cycle = new Cycle();
        $relation = $cycle->profileAcademicYears();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertEquals('cycle_id', $relation->getForeignKeyName());
    }

    public function test_cycle_soft_deletes(): void
    {
        $cycle = new Cycle();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($cycle)
        ));
    }
}
