<?php

namespace Tests\Feature\Controllers;

use App\Models\Cycle;
use Tests\TestCase;

class CycleControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Create test data if needed
    }

    public function test_index_displays_all_cycles(): void
    {
        $response = $this->get(route('cycles.index'));
        
        $response->assertStatus(200);
        $response->assertViewIs('cycles.index');
    }

    public function test_create_displays_create_form(): void
    {
        $response = $this->get(route('cycles.create'));
        
        $response->assertStatus(200);
        $response->assertViewIs('cycles.create');
    }

    public function test_store_creates_new_cycle(): void
    {
        $data = [
            'name' => 'Cycle Test',
            'duration' => 3
        ];

        $response = $this->post(route('cycles.store'), $data);

        $response->assertRedirect(route('cycles.index'));
        $this->assertDatabaseHas('st_cycles', $data);
    }

    public function test_show_displays_cycle_details(): void
    {
        $cycle = Cycle::factory()->create();

        $response = $this->get(route('cycles.show', $cycle));

        $response->assertStatus(200);
        $response->assertViewIs('cycles.show');
        $response->assertViewHas('cycle', $cycle);
    }

    public function test_edit_displays_edit_form(): void
    {
        $cycle = Cycle::factory()->create();

        $response = $this->get(route('cycles.edit', $cycle));

        $response->assertStatus(200);
        $response->assertViewIs('cycles.edit');
    }

    public function test_update_modifies_cycle(): void
    {
        $cycle = Cycle::factory()->create();
        $data = ['name' => 'Updated Cycle'];

        $response = $this->put(route('cycles.update', $cycle), $data);

        $response->assertRedirect(route('cycles.index'));
        $this->assertDatabaseHas('st_cycles', $data);
    }

    public function test_destroy_deletes_cycle(): void
    {
        $cycle = Cycle::factory()->create();

        $response = $this->delete(route('cycles.destroy', $cycle));

        $response->assertRedirect(route('cycles.index'));
        $this->assertSoftDeleted('st_cycles', ['id' => $cycle->id]);
    }
}
