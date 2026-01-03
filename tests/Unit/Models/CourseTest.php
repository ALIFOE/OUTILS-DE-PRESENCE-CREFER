<?php

namespace Tests\Unit\Models;

use App\Models\Course;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class CourseTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_course_has_correct_table_name(): void
    {
        $course = new Course();
        $this->assertEquals('st_courses', $course->getTable());
    }

    public function test_course_has_many_class_sessions(): void
    {
        $course = new Course();
        $relation = $course->classSessions();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertEquals('course_id', $relation->getForeignKeyName());
    }

    public function test_course_has_many_attendances(): void
    {
        $course = new Course();
        $relation = $course->attendances();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertEquals('course_id', $relation->getForeignKeyName());
    }

    public function test_course_soft_deletes(): void
    {
        $course = new Course();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($course)
        ));
    }
}
