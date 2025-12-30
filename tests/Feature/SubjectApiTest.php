<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Subject;
use App\Models\Term;

class SubjectApiTest extends TestCase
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

    public function test_can_create_subject()
    {
        $term = Term::factory()->create();
        $response = $this->postJson('/api/subjects', [
            'name' => 'Test Subject',
            'description' => 'Test description',
            'term_id' => $term->id,
        ]);
        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Test Subject']);
        $this->assertDatabaseHas('subjects', ['name' => 'Test Subject']);
    }

    public function test_can_list_subjects()
    {
        Subject::factory()->count(2)->create();
        $response = $this->getJson('/api/subjects');
        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_can_show_subject()
    {
        $subject = Subject::factory()->create();
        $response = $this->getJson('/api/subjects/' . $subject->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $subject->id]);
    }

    public function test_can_update_subject()
    {
        $subject = Subject::factory()->create();
        $response = $this->putJson('/api/subjects/' . $subject->id, [
            'name' => 'Updated Name',
        ]);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Updated Name']);
        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'name' => 'Updated Name']);
    }

    public function test_can_soft_delete_subject()
    {
        $subject = Subject::factory()->create();
        $response = $this->deleteJson('/api/subjects/' . $subject->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['message' => 'Deleted successfully.']);
        $this->assertSoftDeleted('subjects', ['id' => $subject->id]);
    }
}
