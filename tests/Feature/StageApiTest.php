<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Stage;
use App\Models\Curriculum;
use App\Models\Grade;

class StageApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_can_create_stage()
    {
        $curriculum = Curriculum::factory()->create();
        $response = $this->postJson('/api/stages', [
            'name' => 'Test Stage',
            'description' => 'Test description',
            'curriculum_id' => $curriculum->id,
        ]);
        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Test Stage']);
        $this->assertDatabaseHas('stages', ['name' => 'Test Stage']);
    }

    public function test_can_list_stages()
    {
        Stage::factory()->count(2)->create();
        $response = $this->getJson('/api/stages');
        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_can_show_stage()
    {
        $stage = Stage::factory()->create();
        $response = $this->getJson('/api/stages/' . $stage->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $stage->id]);
    }

    public function test_can_update_stage()
    {
        $stage = Stage::factory()->create();
        $response = $this->putJson('/api/stages/' . $stage->id, [
            'name' => 'Updated Name',
        ]);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Updated Name']);
        $this->assertDatabaseHas('stages', ['id' => $stage->id, 'name' => 'Updated Name']);
    }

    public function test_can_soft_delete_stage_without_children()
    {
        $stage = Stage::factory()->create();
        $response = $this->deleteJson('/api/stages/' . $stage->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['message' => 'Deleted successfully.']);
        $this->assertSoftDeleted('stages', ['id' => $stage->id]);
    }

    public function test_cannot_delete_stage_with_grades()
    {
        $stage = Stage::factory()->create();
        Grade::factory()->create(['stage_id' => $stage->id]);
        $response = $this->deleteJson('/api/stages/' . $stage->id);
        $response->assertStatus(400)
            ->assertJsonFragment(['message' => "Can't delete because it has grades."]);
        $this->assertDatabaseHas('stages', ['id' => $stage->id, 'deleted_at' => null]);
    }
}
