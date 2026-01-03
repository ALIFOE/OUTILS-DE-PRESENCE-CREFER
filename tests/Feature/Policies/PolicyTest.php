<?php

namespace Tests\Feature\Policies;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Profile;
use App\Models\Course;
use App\Models\ClassSession;
use App\Models\Attendance;

class PolicyTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $teacher;
    protected User $student;
    protected Profile $profile;
    protected Course $course;
    protected ClassSession $classSession;
    protected Attendance $attendance;

    protected function setUp(): void
    {
        parent::setUp();

        // Créer les utilisateurs de test
        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@test.com',
        ]);

        $this->teacher = User::factory()->create([
            'role' => 'teacher',
            'email' => 'teacher@test.com',
        ]);

        $this->student = User::factory()->create([
            'role' => 'student',
            'email' => 'student@test.com',
        ]);

        // Créer les données de test
        $this->profile = Profile::factory()->create([
            'user_id' => $this->student->id,
        ]);

        $this->course = Course::factory()->create();
        $this->course->teachers()->attach($this->teacher->id);

        $this->classSession = ClassSession::factory()->create([
            'course_id' => $this->course->id,
        ]);

        $this->attendance = Attendance::factory()->create([
            'student_id' => $this->student->id,
            'class_session_id' => $this->classSession->id,
        ]);
    }

    /**
     * Test: Admin can view any profile
     */
    public function test_admin_can_view_any_profile(): void
    {
        $this->assertTrue(
            $this->admin->can('view', $this->profile)
        );
    }

    /**
     * Test: Teacher can view any profile
     */
    public function test_teacher_can_view_any_profile(): void
    {
        $this->assertTrue(
            $this->teacher->can('view', $this->profile)
        );
    }

    /**
     * Test: Student can only view own profile
     */
    public function test_student_can_only_view_own_profile(): void
    {
        // Student can view own profile
        $this->assertTrue(
            $this->student->can('view', $this->profile)
        );

        // Student cannot view other profiles
        $otherProfile = Profile::factory()->create();
        $this->assertFalse(
            $this->student->can('view', $otherProfile)
        );
    }

    /**
     * Test: Admin can create courses
     */
    public function test_admin_can_create_courses(): void
    {
        $this->assertTrue(
            $this->admin->can('create', Course::class)
        );
    }

    /**
     * Test: Teacher can create courses
     */
    public function test_teacher_can_create_courses(): void
    {
        $this->assertTrue(
            $this->teacher->can('create', Course::class)
        );
    }

    /**
     * Test: Student cannot create courses
     */
    public function test_student_cannot_create_courses(): void
    {
        $this->assertFalse(
            $this->student->can('create', Course::class)
        );
    }

    /**
     * Test: Teacher can manage own course
     */
    public function test_teacher_can_manage_own_course(): void
    {
        $this->assertTrue(
            $this->teacher->can('update', $this->course)
        );

        $this->assertTrue(
            $this->teacher->can('manageSessions', $this->course)
        );
    }

    /**
     * Test: Teacher cannot manage other courses
     */
    public function test_teacher_cannot_manage_other_courses(): void
    {
        $otherCourse = Course::factory()->create();
        
        $this->assertFalse(
            $this->teacher->can('update', $otherCourse)
        );
    }

    /**
     * Test: Admin can manage attendance
     */
    public function test_admin_can_manage_attendance(): void
    {
        $this->assertTrue(
            $this->admin->can('view', $this->attendance)
        );

        $this->assertTrue(
            $this->admin->can('create', Attendance::class)
        );

        $this->assertTrue(
            $this->admin->can('update', $this->attendance)
        );

        $this->assertTrue(
            $this->admin->can('delete', $this->attendance)
        );
    }

    /**
     * Test: Teacher can manage attendance for own course
     */
    public function test_teacher_can_manage_attendance_for_own_course(): void
    {
        $this->assertTrue(
            $this->teacher->can('view', $this->attendance)
        );

        $this->assertTrue(
            $this->teacher->can('create', Attendance::class)
        );
    }

    /**
     * Test: Student can only view own attendance
     */
    public function test_student_can_only_view_own_attendance(): void
    {
        $this->assertTrue(
            $this->student->can('view', $this->attendance)
        );

        $otherAttendance = Attendance::factory()->create([
            'student_id' => $this->teacher->id,
        ]);

        $this->assertFalse(
            $this->student->can('view', $otherAttendance)
        );
    }

    /**
     * Test: Student cannot record attendance
     */
    public function test_student_cannot_record_attendance(): void
    {
        $this->assertFalse(
            $this->student->can('create', Attendance::class)
        );
    }

    /**
     * Test: Gates work correctly
     */
    public function test_gates_work_correctly(): void
    {
        // Admin gate
        $this->assertTrue(
            $this->admin->can('isAdmin')
        );

        $this->assertFalse(
            $this->teacher->can('isAdmin')
        );

        // Teacher gate
        $this->assertTrue(
            $this->teacher->can('isTeacher')
        );

        $this->assertFalse(
            $this->student->can('isTeacher')
        );

        // Student gate
        $this->assertTrue(
            $this->student->can('isStudent')
        );

        $this->assertFalse(
            $this->admin->can('isStudent')
        );

        // TeacherOrAdmin gate
        $this->assertTrue(
            $this->teacher->can('isTeacherOrAdmin')
        );

        $this->assertTrue(
            $this->admin->can('isTeacherOrAdmin')
        );

        $this->assertFalse(
            $this->student->can('isTeacherOrAdmin')
        );
    }
}
