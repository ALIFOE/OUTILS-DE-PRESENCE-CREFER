<?php

namespace Tests\Unit\Models;

use App\Models\AcademicYear;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class AcademicYearTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_academic_year_has_correct_table_name(): void
    {
        $year = new AcademicYear();
        $this->assertEquals('academic_years', $year->getTable());
    }

    public function test_academic_year_has_fillable_fields(): void
    {
        $year = new AcademicYear();
        $expected = ['year', 'status'];
        $this->assertEquals($expected, $year->getFillable());
    }

    public function test_academic_year_has_many_profile_academic_years(): void
    {
        $year = new AcademicYear();
        $relation = $year->profileAcademicYears();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertEquals('academic_year_id', $relation->getForeignKeyName());
    }

    public function test_academic_year_soft_deletes(): void
    {
        $year = new AcademicYear();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($year)
        ));
    }
}
