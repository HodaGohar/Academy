<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Curriculum;
use App\Models\Stage;

class CurriculumApiTest extends TestCase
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

    public function test_can_create_curriculum()
    {
        $response = $this->postJson('/api/curricula', [
            'name' => 'Test Curriculum',
            'description' => 'Test description',
        ]);
        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Test Curriculum']);
        $this->assertDatabaseHas('curricula', ['name' => 'Test Curriculum']);
    }

    public function test_can_list_curricula()
    {
        Curriculum::factory()->count(2)->create();
        $response = $this->getJson('/api/curricula');
        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_can_show_curriculum()
    {
        $curriculum = Curriculum::factory()->create();
        $response = $this->getJson('/api/curricula/' . $curriculum->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $curriculum->id]);
    }

    public function test_can_update_curriculum()
    {
        $curriculum = Curriculum::factory()->create();
        $response = $this->putJson('/api/curricula/' . $curriculum->id, [
            'name' => 'Updated Name',
        ]);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Updated Name']);
        $this->assertDatabaseHas('curricula', ['id' => $curriculum->id, 'name' => 'Updated Name']);
    }

    public function test_can_soft_delete_curriculum_without_children()
    {
        $curriculum = Curriculum::factory()->create();
        $response = $this->deleteJson('/api/curricula/' . $curriculum->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['message' => 'Deleted successfully.']);
        $this->assertSoftDeleted('curricula', ['id' => $curriculum->id]);
    }

    public function test_cannot_delete_curriculum_with_stages()
    {
        $curriculum = Curriculum::factory()->create();
        Stage::factory()->create(['curriculum_id' => $curriculum->id]);
        $response = $this->deleteJson('/api/curricula/' . $curriculum->id);
        $response->assertStatus(400)
            ->assertJsonFragment(['message' => "Can't delete because it has stages."]);
        $this->assertDatabaseHas('curricula', ['id' => $curriculum->id, 'deleted_at' => null]);
    }
}
