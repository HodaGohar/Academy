<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Subject;
use App\Models\Term;

class SubjectModelTest extends TestCase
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

    public function test_subject_belongs_to_term()
    {
        $term = Term::factory()->create();
        $subject = Subject::factory()->create(['term_id' => $term->id]);
        $this->assertInstanceOf(Term::class, $subject->term);
        $this->assertEquals($term->id, $subject->term->id);
    }

    public function test_subject_soft_delete()
    {
        $subject = Subject::factory()->create();
        $subject->delete();
        $this->assertSoftDeleted($subject);
    }
}
