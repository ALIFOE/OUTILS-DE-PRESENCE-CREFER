<?php

namespace Tests\Feature\Validation;

use App\Models\Cycle;
use App\Models\Classroom;
use Tests\TestCase;

class ProfileValidationTest extends TestCase
{
    public function test_profile_first_name_is_required(): void
    {
        $cycle = Cycle::factory()->create();
        $classroom = Classroom::factory()->create();

        $data = [
            'lastName' => 'Test',
            'email' => 'test@example.com',
            'cycle_id' => $cycle->id,
            'class_id' => $classroom->id
        ];

        $response = $this->post(route('profiles.store'), $data);

        $response->assertSessionHasErrors('firstName');
    }

    public function test_profile_last_name_is_required(): void
    {
        $cycle = Cycle::factory()->create();
        $classroom = Classroom::factory()->create();

        $data = [
            'firstName' => 'Jean',
            'email' => 'test@example.com',
            'cycle_id' => $cycle->id,
            'class_id' => $classroom->id
        ];

        $response = $this->post(route('profiles.store'), $data);

        $response->assertSessionHasErrors('lastName');
    }

    public function test_profile_email_must_be_valid(): void
    {
        $cycle = Cycle::factory()->create();
        $classroom = Classroom::factory()->create();

        $data = [
            'firstName' => 'Jean',
            'lastName' => 'Test',
            'email' => 'invalid-email',
            'cycle_id' => $cycle->id,
            'class_id' => $classroom->id
        ];

        $response = $this->post(route('profiles.store'), $data);

        $response->assertSessionHasErrors('email');
    }

    public function test_profile_email_must_be_unique(): void
    {
        $cycle = Cycle::factory()->create();
        $classroom = Classroom::factory()->create();

        $existingProfile = \App\Models\Profile::factory()->create([
            'email' => 'duplicate@example.com'
        ]);

        $data = [
            'firstName' => 'Jean',
            'lastName' => 'Test',
            'email' => 'duplicate@example.com',
            'cycle_id' => $cycle->id,
            'class_id' => $classroom->id
        ];

        $response = $this->post(route('profiles.store'), $data);

        $response->assertSessionHasErrors('email');
    }

    public function test_profile_cycle_id_must_exist(): void
    {
        $classroom = Classroom::factory()->create();

        $data = [
            'firstName' => 'Jean',
            'lastName' => 'Test',
            'email' => 'test@example.com',
            'cycle_id' => 99999,
            'class_id' => $classroom->id
        ];

        $response = $this->post(route('profiles.store'), $data);

        $response->assertSessionHasErrors('cycle_id');
    }

    public function test_profile_class_id_must_exist(): void
    {
        $cycle = Cycle::factory()->create();

        $data = [
            'firstName' => 'Jean',
            'lastName' => 'Test',
            'email' => 'test@example.com',
            'cycle_id' => $cycle->id,
            'class_id' => 99999
        ];

        $response = $this->post(route('profiles.store'), $data);

        $response->assertSessionHasErrors('class_id');
    }

    public function test_profile_accepts_valid_data(): void
    {
        $cycle = Cycle::factory()->create();
        $classroom = Classroom::factory()->create();

        $data = [
            'firstName' => 'Jean',
            'lastName' => 'Dupont',
            'email' => 'jean@example.com',
            'phoneNumber' => '0123456789',
            'cycle_id' => $cycle->id,
            'class_id' => $classroom->id
        ];

        $response = $this->post(route('profiles.store'), $data);

        $response->assertRedirect(route('profiles.index'));
    }
}
