<?php

namespace Tests\Feature\Controllers;

use App\Models\Attendance;
use App\Models\Profile;
use App\Models\Course;
use App\Models\Practice;
use App\Models\Hour;
use Tests\TestCase;

class AttendanceControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_index_displays_all_attendances(): void
    {
        $response = $this->get(route('attendances.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('attendances.index');
    }

    public function test_create_displays_create_form(): void
    {
        $response = $this->get(route('attendances.create'));
        
        $response->assertStatus(200);
        $response->assertViewIs('attendances.create');
    }

    public function test_store_creates_new_attendance(): void
    {
        $profile = Profile::factory()->create();
        $course = Course::factory()->create();
        $practice = Practice::factory()->create();
        $hour = Hour::factory()->create();

        $data = [
            'target_id' => $profile->id,
            'course_id' => $course->id,
            'practice_id' => $practice->id,
            'hour_id' => $hour->id,
            'attendanceDate' => now()->format('Y-m-d'),
            'is_student' => true,
            'is_for_day' => false,
            'is_late' => false
        ];

        $response = $this->post(route('attendances.store'), $data);

        $response->assertRedirect(route('attendances.index'));
        $this->assertDatabaseHas('st_attendances', [
            'target_id' => $profile->id,
            'course_id' => $course->id
        ]);
    }

    public function test_show_displays_attendance_details(): void
    {
        $attendance = Attendance::factory()->create();

        $response = $this->get(route('attendances.show', $attendance));

        $response->assertStatus(200);
        $response->assertViewIs('attendances.show');
        $response->assertViewHas('attendance', $attendance);
    }

    public function test_edit_displays_edit_form(): void
    {
        $attendance = Attendance::factory()->create();

        $response = $this->get(route('attendances.edit', $attendance));

        $response->assertStatus(200);
        $response->assertViewIs('attendances.edit');
    }

    public function test_update_modifies_attendance(): void
    {
        $attendance = Attendance::factory()->create();
        $data = ['is_late' => true];

        $response = $this->put(route('attendances.update', $attendance), $data);

        $response->assertRedirect(route('attendances.index'));
        $this->assertDatabaseHas('st_attendances', ['id' => $attendance->id, 'is_late' => true]);
    }

    public function test_destroy_deletes_attendance(): void
    {
        $attendance = Attendance::factory()->create();

        $response = $this->delete(route('attendances.destroy', $attendance));

        $response->assertRedirect(route('attendances.index'));
        $this->assertSoftDeleted('st_attendances', ['id' => $attendance->id]);
    }
}
