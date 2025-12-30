<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Term;
use App\Models\Grade;
use App\Models\Subject;

class TermModelTest extends TestCase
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

    public function test_term_belongs_to_grade()
    {
        $grade = Grade::factory()->create();
        $term = Term::factory()->create(['grade_id' => $grade->id]);
        $this->assertInstanceOf(Grade::class, $term->grade);
        $this->assertEquals($grade->id, $term->grade->id);
    }

    public function test_term_has_many_subjects()
    {
        $term = Term::factory()->create();
        $subject1 = Subject::factory()->create(['term_id' => $term->id]);
        $subject2 = Subject::factory()->create(['term_id' => $term->id]);
        $this->assertCount(2, $term->subjects);
        $this->assertTrue($term->subjects->contains($subject1));
        $this->assertTrue($term->subjects->contains($subject2));
    }

    public function test_term_soft_delete()
    {
        $term = Term::factory()->create();
        $term->delete();
        $this->assertSoftDeleted($term);
    }
}
