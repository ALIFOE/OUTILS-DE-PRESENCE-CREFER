<?php

namespace Tests\Unit\Models;

use App\Models\ProfileAcademicYear;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class ProfileAcademicYearTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_profile_academic_year_has_correct_table_name(): void
    {
        $enrollment = new ProfileAcademicYear();
        $this->assertEquals('profile_academic_years', $enrollment->getTable());
    }

    public function test_profile_academic_year_belongs_to_student(): void
    {
        $enrollment = new ProfileAcademicYear();
        $relation = $enrollment->student();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertEquals('student_id', $relation->getForeignKeyName());
    }

    public function test_profile_academic_year_belongs_to_academic_year(): void
    {
        $enrollment = new ProfileAcademicYear();
        $relation = $enrollment->academicYear();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertEquals('academic_year_id', $relation->getForeignKeyName());
    }

    public function test_profile_academic_year_belongs_to_cycle(): void
    {
        $enrollment = new ProfileAcademicYear();
        $relation = $enrollment->cycle();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertEquals('cycle_id', $relation->getForeignKeyName());
    }

    public function test_profile_academic_year_belongs_to_classroom(): void
    {
        $enrollment = new ProfileAcademicYear();
        $relation = $enrollment->classroom();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertEquals('class_id', $relation->getForeignKeyName());
    }

    public function test_profile_academic_year_has_fillable_fields(): void
    {
        $enrollment = new ProfileAcademicYear();
        $expected = ['student_id', 'academic_year_id', 'cycle_id', 'enrollmentStatus', 'class_id'];
        $this->assertEquals($expected, $enrollment->getFillable());
    }

    public function test_profile_academic_year_soft_deletes(): void
    {
        $enrollment = new ProfileAcademicYear();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($enrollment)
        ));
    }
}
