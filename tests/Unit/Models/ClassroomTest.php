<?php

namespace Tests\Unit\Models;

use App\Models\Classroom;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class ClassroomTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_classroom_has_correct_table_name(): void
    {
        $classroom = new Classroom();
        $this->assertEquals('st_classes', $classroom->getTable());
    }

    public function test_classroom_has_fillable_fields(): void
    {
        $classroom = new Classroom();
        $expected = ['name', 'code'];
        $this->assertEquals($expected, $classroom->getFillable());
    }

    public function test_classroom_has_many_profiles(): void
    {
        $classroom = new Classroom();
        $relation = $classroom->profiles();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertEquals('class_id', $relation->getForeignKeyName());
    }

    public function test_classroom_has_many_profile_academic_years(): void
    {
        $classroom = new Classroom();
        $relation = $classroom->profileAcademicYears();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertEquals('class_id', $relation->getForeignKeyName());
    }

    public function test_classroom_soft_deletes(): void
    {
        $classroom = new Classroom();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($classroom)
        ));
    }
}
