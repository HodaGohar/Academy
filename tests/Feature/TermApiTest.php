<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Term;
use App\Models\Grade;
use App\Models\Subject;

class TermApiTest extends TestCase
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

    public function test_can_create_term()
    {
        $grade = Grade::factory()->create();
        $response = $this->postJson('/api/terms', [
            'name' => 'Test Term',
            'description' => 'Test description',
            'grade_id' => $grade->id,
        ]);
        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Test Term']);
        $this->assertDatabaseHas('terms', ['name' => 'Test Term']);
    }

    public function test_can_list_terms()
    {
        Term::factory()->count(2)->create();
        $response = $this->getJson('/api/terms');
        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_can_show_term()
    {
        $term = Term::factory()->create();
        $response = $this->getJson('/api/terms/' . $term->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $term->id]);
    }

    public function test_can_update_term()
    {
        $term = Term::factory()->create();
        $response = $this->putJson('/api/terms/' . $term->id, [
            'name' => 'Updated Name',
        ]);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Updated Name']);
        $this->assertDatabaseHas('terms', ['id' => $term->id, 'name' => 'Updated Name']);
    }

    public function test_can_soft_delete_term_without_children()
    {
        $term = Term::factory()->create();
        $response = $this->deleteJson('/api/terms/' . $term->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['message' => 'Deleted successfully.']);
        $this->assertSoftDeleted('terms', ['id' => $term->id]);
    }

    public function test_cannot_delete_term_with_subjects()
    {
        $term = Term::factory()->create();
        Subject::factory()->create(['term_id' => $term->id]);
        $response = $this->deleteJson('/api/terms/' . $term->id);
        $response->assertStatus(400)
            ->assertJsonFragment(['message' => "Can't delete because it has subjects."]);
        $this->assertDatabaseHas('terms', ['id' => $term->id, 'deleted_at' => null]);
    }
}
