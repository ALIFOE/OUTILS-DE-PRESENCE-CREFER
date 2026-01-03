<?php

namespace Tests\Feature\Controllers;

use App\Models\Profile;
use App\Models\Cycle;
use App\Models\Classroom;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_index_displays_all_profiles(): void
    {
        $response = $this->get(route('profiles.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('profiles.index');
    }

    public function test_create_displays_create_form(): void
    {
        $response = $this->get(route('profiles.create'));
        
        $response->assertStatus(200);
        $response->assertViewIs('profiles.create');
        $response->assertViewHas('cycles');
        $response->assertViewHas('classrooms');
    }

    public function test_store_creates_new_profile(): void
    {
        $cycle = Cycle::factory()->create();
        $classroom = Classroom::factory()->create();

        $data = [
            'firstName' => 'Jean',
            'lastName' => 'Dupont',
            'email' => 'jean@example.com',
            'phoneNumber' => '0123456789',
            'cycle_id' => $cycle->id,
            'class_id' => $classroom->id,
            'address' => json_encode(['rue' => 'Rue Test'])
        ];

        $response = $this->post(route('profiles.store'), $data);

        $response->assertRedirect(route('profiles.index'));
        $this->assertDatabaseHas('profiles', [
            'firstName' => 'Jean',
            'lastName' => 'Dupont'
        ]);
    }

    public function test_show_displays_profile_details(): void
    {
        $profile = Profile::factory()->create();

        $response = $this->get(route('profiles.show', $profile));

        $response->assertStatus(200);
        $response->assertViewIs('profiles.show');
        $response->assertViewHas('profile', $profile);
    }

    public function test_edit_displays_edit_form(): void
    {
        $profile = Profile::factory()->create();

        $response = $this->get(route('profiles.edit', $profile));

        $response->assertStatus(200);
        $response->assertViewIs('profiles.edit');
        $response->assertViewHas('profile', $profile);
    }

    public function test_update_modifies_profile(): void
    {
        $profile = Profile::factory()->create();
        $data = ['firstName' => 'Updated Name'];

        $response = $this->put(route('profiles.update', $profile), $data);

        $response->assertRedirect(route('profiles.index'));
        $this->assertDatabaseHas('profiles', $data);
    }

    public function test_destroy_deletes_profile(): void
    {
        $profile = Profile::factory()->create();

        $response = $this->delete(route('profiles.destroy', $profile));

        $response->assertRedirect(route('profiles.index'));
        $this->assertSoftDeleted('profiles', ['id' => $profile->id]);
    }
}
