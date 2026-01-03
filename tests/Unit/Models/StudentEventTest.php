<?php

namespace Tests\Unit\Models;

use App\Models\StudentEvent;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class StudentEventTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_student_event_has_correct_table_name(): void
    {
        $event = new StudentEvent();
        $this->assertEquals('st_student_events', $event->getTable());
    }

    public function test_student_event_belongs_to_profile(): void
    {
        $event = new StudentEvent();
        $relation = $event->profile();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertEquals('profile_id', $relation->getForeignKeyName());
    }

    public function test_student_event_has_fillable_fields(): void
    {
        $event = new StudentEvent();
        $expected = ['profile_id', 'event_type', 'description', 'eventDate'];
        $this->assertEquals($expected, $event->getFillable());
    }

    public function test_student_event_casts_event_date(): void
    {
        $event = new StudentEvent();
        $casts = $event->getCasts();
        
        $this->assertEquals('date', $casts['eventDate']);
    }

    public function test_student_event_soft_deletes(): void
    {
        $event = new StudentEvent();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($event)
        ));
    }
}
