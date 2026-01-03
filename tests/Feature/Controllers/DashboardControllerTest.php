<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\User;
use App\Models\Profile;
use App\Models\Course;
use App\Models\Cycle;
use App\Models\Classroom;
use App\Models\ClassSession;
use App\Models\Attendance;
use App\Models\Hour;
use App\Models\StudentEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a user and authenticate
        $this->user = User::factory()->create();
    }

    /**
     * Test that authenticated users can access the dashboard
     */
    public function test_authenticated_user_can_access_dashboard()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');
    }

    /**
     * Test that unauthenticated users are redirected to login
     */
    public function test_unauthenticated_users_are_redirected_to_login()
    {
        $response = $this->get(route('dashboard'));

        $response->assertStatus(302);
        $response->assertRedirect(route('login'));
    }

    /**
     * Test dashboard displays total statistics
     */
    public function test_dashboard_displays_total_statistics()
    {
        // Create test data
        Profile::factory()->count(5)->create();
        Course::factory()->count(3).create();
        Cycle::factory()->count(2)->create();
        Classroom::factory()->count(4)->create();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('totalStudents', 5);
        $response->assertViewHas('totalCourses', 3);
        $response->assertViewHas('totalCycles', 2);
        $response->assertViewHas('totalClasses', 4);
    }

    /**
     * Test dashboard calculates attendance rate correctly
     */
    public function test_dashboard_calculates_attendance_rate()
    {
        // Create test data
        $course = Course::factory()->create();
        $hour = Hour::factory()->create();

        // Create 10 attendance records: 7 present, 3 absent
        for ($i = 0; $i < 7; $i++) {
            Attendance::factory()->create([
                'course_id' => $course->id,
                'hour_id' => $hour->id,
                'is_student' => 1,
            ]);
        }

        for ($i = 0; $i < 3; $i++) {
            Attendance::factory()->create([
                'course_id' => $course->id,
                'hour_id' => $hour->id,
                'is_student' => 0,
            ]);
        }

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        // 7/10 = 70%
        $response->assertViewHas('attendanceRate', 70);
    }

    /**
     * Test dashboard calculates absentee rate correctly
     */
    public function test_dashboard_calculates_absentee_rate()
    {
        // Create test data
        $course = Course::factory()->create();
        $hour = Hour::factory()->create();

        // Create 10 attendance records: 6 present, 4 absent
        for ($i = 0; $i < 6; $i++) {
            Attendance::factory()->create([
                'course_id' => $course->id,
                'hour_id' => $hour->id,
                'is_student' => 1,
            ]);
        }

        for ($i = 0; $i < 4; $i++) {
            Attendance::factory()->create([
                'course_id' => $course->id,
                'hour_id' => $hour->id,
                'is_student' => 0,
            ]);
        }

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        // 4/10 = 40%
        $response->assertViewHas('absenteeRate', 40);
    }

    /**
     * Test dashboard provides attendance statistics by course
     */
    public function test_dashboard_provides_attendance_stats_by_course()
    {
        // Create test data
        $course1 = Course::factory()->create(['name' => 'Course 1']);
        $course2 = Course::factory()->create(['name' => 'Course 2']);
        $hour = Hour::factory()->create();

        // Add attendance for course 1
        Attendance::factory()->create([
            'course_id' => $course1->id,
            'hour_id' => $hour->id,
            'is_student' => 1,
        ]);

        // Add attendance for course 2
        Attendance::factory()->create([
            'course_id' => $course2->id,
            'hour_id' => $hour->id,
            'is_student' => 0,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('attendanceStats');

        $stats = $response->viewData('attendanceStats');
        $this->assertIsArray($stats);
        $this->assertGreaterThan(0, count($stats));
    }

    /**
     * Test dashboard provides students grouped by classroom
     */
    public function test_dashboard_provides_students_by_classroom()
    {
        // Create test data
        $classroom1 = Classroom::factory()->create(['name' => 'Class A']);
        $classroom2 = Classroom::factory()->create(['name' => 'Class B']);

        Profile::factory()->create(['classroom_id' => $classroom1->id]);
        Profile::factory()->count(2)->create(['classroom_id' => $classroom2->id]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('studentsByClass');

        $studentsByClass = $response->viewData('studentsByClass');
        $this->assertIsArray($studentsByClass);
    }

    /**
     * Test dashboard provides courses grouped by cycle
     */
    public function test_dashboard_provides_courses_by_cycle()
    {
        // Create test data
        $cycle = Cycle::factory()->create(['name' => 'Cycle 1']);
        Course::factory()->count(3)->create(['cycle_id' => $cycle->id]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('coursesPerCycle');

        $coursesPerCycle = $response->viewData('coursesPerCycle');
        $this->assertIsArray($coursesPerCycle);
    }

    /**
     * Test dashboard provides top classes
     */
    public function test_dashboard_provides_top_classes()
    {
        // Create test data
        $classroom1 = Classroom::factory()->create(['name' => 'Class A']);
        $classroom2 = Classroom::factory()->create(['name' => 'Class B']);

        Profile::factory()->count(5)->create(['classroom_id' => $classroom1->id]);
        Profile::factory()->count(3)->create(['classroom_id' => $classroom2->id]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('topClasses');

        $topClasses = $response->viewData('topClasses');
        $this->assertIsArray($topClasses);
        // Should have at most 5 classes
        $this->assertLessThanOrEqual(5, count($topClasses));
    }

    /**
     * Test dashboard provides recent students
     */
    public function test_dashboard_provides_recent_students()
    {
        // Create recent students
        Profile::factory()->count(5)->create();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('recentStudents');

        $recentStudents = $response->viewData('recentStudents');
        $this->assertIsCollection($recentStudents);
    }

    /**
     * Test dashboard provides upcoming classes
     */
    public function test_dashboard_provides_upcoming_classes()
    {
        // Create test data
        $course = Course::factory()->create();
        $classroom = Classroom::factory()->create();
        $hour = Hour::factory()->create();

        // Create upcoming class sessions
        ClassSession::factory()->count(3)->create([
            'course_id' => $course->id,
            'classroom_id' => $classroom->id,
            'hour_id' => $hour->id,
            'session_date' => now()->addDays(5),
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('upcomingClasses');

        $upcomingClasses = $response->viewData('upcomingClasses');
        $this->assertIsCollection($upcomingClasses);
    }

    /**
     * Test dashboard provides recent activities
     */
    public function test_dashboard_provides_recent_activities()
    {
        // Create test data
        Profile::factory()->count(2)->create();
        $course = Course::factory()->create();
        $hour = Hour::factory()->create();
        Attendance::factory()->count(2)->create([
            'course_id' => $course->id,
            'hour_id' => $hour->id,
        ]);
        StudentEvent::factory()->count(2)->create();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('recentActivities');

        $recentActivities = $response->viewData('recentActivities');
        $this->assertIsArray($recentActivities);
        // Should have at most 10 activities
        $this->assertLessThanOrEqual(10, count($recentActivities));
    }

    /**
     * Test dashboard calculates student to classroom ratio
     */
    public function test_dashboard_calculates_student_to_classroom_ratio()
    {
        // Create test data
        $classroom1 = Classroom::factory()->create();
        $classroom2 = Classroom::factory()->create();

        Profile::factory()->count(10)->create(['classroom_id' => $classroom1->id]);
        Profile::factory()->count(5)->create(['classroom_id' => $classroom2->id]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('studentToClassRatio');

        $ratio = $response->viewData('studentToClassRatio');
        // (10 + 5) / 2 = 7.5
        $this->assertGreaterThan(0, $ratio);
    }

    /**
     * Test dashboard view has all required variables
     */
    public function test_dashboard_view_has_all_required_variables()
    {
        Profile::factory()->count(2)->create();
        Course::factory()->count(2)->create();
        Cycle::factory()->count(2)->create();
        Classroom::factory()->count(2)->create();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHasAll([
            'totalStudents',
            'totalCourses',
            'totalCycles',
            'totalClasses',
            'attendanceStats',
            'studentsByClass',
            'coursesPerCycle',
            'recentActivities',
            'topClasses',
            'recentStudents',
            'upcomingClasses',
            'attendanceRate',
            'absenteeRate',
            'studentToClassRatio',
        ]);
    }
}
