<?php

namespace Tests\Unit\Models;

use App\Models\ClassSession;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class ClassSessionTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_class_session_belongs_to_course(): void
    {
        $session = new ClassSession();
        $relation = $session->course();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
    }

    public function test_class_session_belongs_to_hour(): void
    {
        $session = new ClassSession();
        $relation = $session->hour();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
    }

    public function test_class_session_belongs_to_classroom(): void
    {
        $session = new ClassSession();
        $relation = $session->classroom();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
    }

    public function test_class_session_has_many_attendances(): void
    {
        $session = new ClassSession();
        $relation = $session->attendances();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
    }

    public function test_class_session_casts_session_date(): void
    {
        $session = new ClassSession();
        $casts = $session->getCasts();
        
        $this->assertEquals('date', $casts['session_date']);
    }

    public function test_class_session_has_fillable_fields(): void
    {
        $session = new ClassSession();
        $expected = ['course_id', 'session_date', 'start_time', 'end_time', 'location', 'notes', 'status'];
        $this->assertEquals($expected, $session->getFillable());
    }
}
