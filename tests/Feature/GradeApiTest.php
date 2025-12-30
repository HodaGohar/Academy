<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Grade;
use App\Models\Stage;
use App\Models\Term;

class GradeApiTest extends TestCase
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

    public function test_can_create_grade()
    {
        $stage = Stage::factory()->create();
        $response = $this->postJson('/api/grades', [
            'name' => 'Test Grade',
            'description' => 'Test description',
            'stage_id' => $stage->id,
        ]);
        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Test Grade']);
        $this->assertDatabaseHas('grades', ['name' => 'Test Grade']);
    }

    public function test_can_list_grades()
    {
        Grade::factory()->count(2)->create();
        $response = $this->getJson('/api/grades');
        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_can_show_grade()
    {
        $grade = Grade::factory()->create();
        $response = $this->getJson('/api/grades/' . $grade->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $grade->id]);
    }

    public function test_can_update_grade()
    {
        $grade = Grade::factory()->create();
        $response = $this->putJson('/api/grades/' . $grade->id, [
            'name' => 'Updated Name',
        ]);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Updated Name']);
        $this->assertDatabaseHas('grades', ['id' => $grade->id, 'name' => 'Updated Name']);
    }

    public function test_can_soft_delete_grade_without_children()
    {
        $grade = Grade::factory()->create();
        $response = $this->deleteJson('/api/grades/' . $grade->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['message' => 'Deleted successfully.']);
        $this->assertSoftDeleted('grades', ['id' => $grade->id]);
    }

    public function test_cannot_delete_grade_with_terms()
    {
        $grade = Grade::factory()->create();
        Term::factory()->create(['grade_id' => $grade->id]);
        $response = $this->deleteJson('/api/grades/' . $grade->id);
        $response->assertStatus(400)
            ->assertJsonFragment(['message' => "Can't delete because it has terms."]);
        $this->assertDatabaseHas('grades', ['id' => $grade->id, 'deleted_at' => null]);
    }
}
