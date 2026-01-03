<?php

namespace Tests\Feature\Authorization;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AuthorizationTest extends TestCase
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
     * Test: Unauthenticated users are redirected to login
     */
    public function test_unauthenticated_users_redirected_to_login(): void
    {
        $this->get('/dashboard')
            ->assertRedirect('/login');

        $this->get('/admin/admins')
            ->assertRedirect('/login');
    }

    /**
     * Test: Authenticated users can access dashboard
     */
    public function test_authenticated_users_can_access_dashboard(): void
    {
        $this->actingAs($this->student)
            ->get('/dashboard')
            ->assertOk();

        $this->actingAs($this->teacher)
            ->get('/dashboard')
            ->assertOk();

        $this->actingAs($this->admin)
            ->get('/dashboard')
            ->assertOk();
    }

    /**
     * Test: Admin middleware allows only admins
     */
    public function test_admin_middleware_allows_only_admins(): void
    {
        // Admin can access admin routes
        $this->actingAs($this->admin)
            ->get('/admin/admins')
            ->assertOk();

        // Teacher cannot access admin routes
        $this->actingAs($this->teacher)
            ->get('/admin/admins')
            ->assertStatus(403);

        // Student cannot access admin routes
        $this->actingAs($this->student)
            ->get('/admin/admins')
            ->assertStatus(403);
    }

    /**
     * Test: Teacher middleware allows teachers and admins
     */
    public function test_teacher_middleware_allows_teachers_and_admins(): void
    {
        // Admin can access teacher routes
        $this->actingAs($this->admin)
            ->get('/teacher/dashboard')
            ->assertOk();

        // Teacher can access teacher routes
        $this->actingAs($this->teacher)
            ->get('/teacher/dashboard')
            ->assertOk();

        // Student cannot access teacher routes
        $this->actingAs($this->student)
            ->get('/teacher/dashboard')
            ->assertStatus(403);
    }

    /**
     * Test: Unauthenticated users are redirected from protected routes
     */
    public function test_unauthenticated_redirected_from_protected_routes(): void
    {
        $this->get('/teacher/dashboard')
            ->assertRedirect('/login');

        $this->get('/admin/admins')
            ->assertRedirect('/login');
    }

    /**
     * Test: Admin can access all admin management routes
     */
    public function test_admin_can_access_all_admin_routes(): void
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
     * Test: Teacher cannot access admin management routes
     */
    public function test_teacher_cannot_access_admin_routes(): void
    {
        $this->actingAs($this->teacher)
            ->get('/admin/admins')
            ->assertStatus(403);

        $this->actingAs($this->teacher)
            ->get('/admin/teachers')
            ->assertStatus(403);

        $this->actingAs($this->teacher)
            ->get('/admin/admins/create')
            ->assertStatus(403);
    }

    /**
     * Test: Student cannot access teacher or admin routes
     */
    public function test_student_cannot_access_restricted_routes(): void
    {
        $this->actingAs($this->student)
            ->get('/teacher/dashboard')
            ->assertStatus(403);

        $this->actingAs($this->student)
            ->get('/admin/admins')
            ->assertStatus(403);

        $this->actingAs($this->student)
            ->get('/teacher/courses')
            ->assertStatus(403);
    }

    /**
     * Test: All authenticated users can access students resource
     */
    public function test_all_authenticated_users_can_access_students_resource(): void
    {
        $this->actingAs($this->admin)
            ->get('/students')
            ->assertOk();

        $this->actingAs($this->teacher)
            ->get('/students')
            ->assertOk();

        $this->actingAs($this->student)
            ->get('/students')
            ->assertOk();
    }

    /**
     * Test: All authenticated users can access courses
     */
    public function test_all_authenticated_users_can_access_courses(): void
    {
        $this->actingAs($this->admin)
            ->get('/courses')
            ->assertOk();

        $this->actingAs($this->teacher)
            ->get('/courses')
            ->assertOk();

        $this->actingAs($this->student)
            ->get('/courses')
            ->assertOk();
    }
}
