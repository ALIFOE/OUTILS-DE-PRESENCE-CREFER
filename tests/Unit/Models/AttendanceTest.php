<?php

namespace Tests\Unit\Models;

use App\Models\Attendance;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class AttendanceTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_attendance_has_correct_table_name(): void
    {
        $attendance = new Attendance();
        $this->assertEquals('st_attendances', $attendance->getTable());
    }

    public function test_attendance_belongs_to_profile(): void
    {
        $attendance = new Attendance();
        $relation = $attendance->profile();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertEquals('target_id', $relation->getForeignKeyName());
    }

    public function test_attendance_belongs_to_course(): void
    {
        $attendance = new Attendance();
        $relation = $attendance->course();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
    }

    public function test_attendance_belongs_to_practice(): void
    {
        $attendance = new Attendance();
        $relation = $attendance->practice();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
    }

    public function test_attendance_belongs_to_hour(): void
    {
        $attendance = new Attendance();
        $relation = $attendance->hour();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
    }

    public function test_attendance_casts_date(): void
    {
        $attendance = new Attendance();
        $casts = $attendance->getCasts();
        
        $this->assertEquals('date', $casts['date']);
    }

    public function test_attendance_casts_booleans(): void
    {
        $attendance = new Attendance();
        $casts = $attendance->getCasts();
        
        $this->assertEquals('boolean', $casts['is_student']);
        $this->assertEquals('boolean', $casts['is_for_day']);
        $this->assertEquals('boolean', $casts['is_late']);
    }

    public function test_attendance_soft_deletes(): void
    {
        $attendance = new Attendance();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($attendance)
        ));
    }
}
