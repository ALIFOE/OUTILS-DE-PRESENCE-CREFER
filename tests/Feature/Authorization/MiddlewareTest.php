<?php

namespace Tests\Feature\Authorization;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class MiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $teacher;
    protected User $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->teacher = User::factory()->create(['role' => 'teacher']);
        $this->student = User::factory()->create(['role' => 'student']);
    }

    /**
     * Test: AdminMiddleware blocks non-admin users
     */
    public function test_admin_middleware_blocks_non_admin(): void
    {
        // Admin passes through
        $this->actingAs($this->admin)
            ->get('/admin/admins')
            ->assertOk();

        // Teacher is blocked
        $this->actingAs($this->teacher)
            ->get('/admin/admins')
            ->assertStatus(403);

        // Student is blocked
        $this->actingAs($this->student)
            ->get('/admin/admins')
            ->assertStatus(403);
    }

    /**
     * Test: TeacherMiddleware allows admin and teacher
     */
    public function test_teacher_middleware_allows_admin_and_teacher(): void
    {
        // Admin passes through
        $this->actingAs($this->admin)
            ->get('/teacher/dashboard')
            ->assertOk();

        // Teacher passes through
        $this->actingAs($this->teacher)
            ->get('/teacher/dashboard')
            ->assertOk();

        // Student is blocked
        $this->actingAs($this->student)
            ->get('/teacher/dashboard')
            ->assertStatus(403);
    }

    /**
     * Test: Unauthenticated users are redirected
     */
    public function test_unauthenticated_users_redirected(): void
    {
        // Admin routes redirect
        $this->get('/admin/admins')
            ->assertRedirect('/login');

        // Teacher routes redirect
        $this->get('/teacher/dashboard')
            ->assertRedirect('/login');
    }

    /**
     * Test: AdminMiddleware returns 403 with proper message
     */
    public function test_admin_middleware_returns_forbidden_status(): void
    {
        $this->actingAs($this->teacher)
            ->get('/admin/admins')
            ->assertStatus(403)
            ->assertForbidden();
    }

    /**
     * Test: TeacherMiddleware returns 403 for students
     */
    public function test_teacher_middleware_returns_forbidden_for_students(): void
    {
        $this->actingAs($this->student)
            ->get('/teacher/dashboard')
            ->assertStatus(403)
            ->assertForbidden();
    }

    /**
     * Test: Multiple admin operations with middleware
     */
    public function test_admin_can_perform_multiple_operations(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/admins')
            ->assertOk();

        $this->actingAs($this->admin)
            ->get('/admin/teachers')
            ->assertOk();

        $this->actingAs($this->admin)
            ->get('/admin/admins/create')
            ->assertOk();

        $this->actingAs($this->admin)
            ->get('/admin/teachers/create')
            ->assertOk();
    }

    /**
     * Test: Teacher can perform teacher-specific operations
     */
    public function test_teacher_can_perform_teacher_operations(): void
    {
        $this->actingAs($this->teacher)
            ->get('/teacher/dashboard')
            ->assertOk();

        $this->actingAs($this->teacher)
            ->get('/teacher/courses')
            ->assertOk();
    }
}
