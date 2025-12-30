<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Grade;
use App\Models\Stage;
use App\Models\Term;

class GradeModelTest extends TestCase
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

    public function test_grade_belongs_to_stage()
    {
        $stage = Stage::factory()->create();
        $grade = Grade::factory()->create(['stage_id' => $stage->id]);
        $this->assertInstanceOf(Stage::class, $grade->stage);
        $this->assertEquals($stage->id, $grade->stage->id);
    }

    public function test_grade_has_many_terms()
    {
        $grade = Grade::factory()->create();
        $term1 = Term::factory()->create(['grade_id' => $grade->id]);
        $term2 = Term::factory()->create(['grade_id' => $grade->id]);
        $this->assertCount(2, $grade->terms);
        $this->assertTrue($grade->terms->contains($term1));
        $this->assertTrue($grade->terms->contains($term2));
    }

    public function test_grade_soft_delete()
    {
        $grade = Grade::factory()->create();
        $grade->delete();
        $this->assertSoftDeleted($grade);
    }
}
