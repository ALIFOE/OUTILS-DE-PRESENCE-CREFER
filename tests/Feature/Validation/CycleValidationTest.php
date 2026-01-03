<?php

namespace Tests\Feature\Validation;

use Tests\TestCase;

class CycleValidationTest extends TestCase
{
    public function test_cycle_name_is_required(): void
    {
        $data = ['duration' => 3];

        $response = $this->post(route('cycles.store'), $data);

        $response->assertSessionHasErrors('name');
    }

    public function test_cycle_duration_is_required(): void
    {
        $data = ['name' => 'Test Cycle'];

        $response = $this->post(route('cycles.store'), $data);

        $response->assertSessionHasErrors('duration');
    }

    public function test_cycle_duration_must_be_numeric(): void
    {
        $data = [
            'name' => 'Test Cycle',
            'duration' => 'not_a_number'
        ];

        $response = $this->post(route('cycles.store'), $data);

        $response->assertSessionHasErrors('duration');
    }

    public function test_cycle_name_must_be_string(): void
    {
        $data = [
            'name' => 12345,
            'duration' => 3
        ];

        $response = $this->post(route('cycles.store'), $data);

        $response->assertSessionHasErrors('name');
    }

    public function test_cycle_accepts_valid_data(): void
    {
        $data = [
            'name' => 'Valid Cycle',
            'duration' => 3
        ];

        $response = $this->post(route('cycles.store'), $data);

        $response->assertRedirect(route('cycles.index'));
        $this->assertDatabaseHas('st_cycles', $data);
    }
}
