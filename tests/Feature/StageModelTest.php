<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Stage;
use App\Models\Curriculum;
use App\Models\Grade;

class StageModelTest extends TestCase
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

    public function test_stage_belongs_to_curriculum()
    {
        $curriculum = Curriculum::factory()->create();
        $stage = Stage::factory()->create(['curriculum_id' => $curriculum->id]);
        $this->assertInstanceOf(Curriculum::class, $stage->curriculum);
        $this->assertEquals($curriculum->id, $stage->curriculum->id);
    }

    public function test_stage_has_many_grades()
    {
        $stage = Stage::factory()->create();
        $grade1 = Grade::factory()->create(['stage_id' => $stage->id]);
        $grade2 = Grade::factory()->create(['stage_id' => $stage->id]);
        $this->assertCount(2, $stage->grades);
        $this->assertTrue($stage->grades->contains($grade1));
        $this->assertTrue($stage->grades->contains($grade2));
    }

    public function test_stage_soft_delete()
    {
        $stage = Stage::factory()->create();
        $stage->delete();
        $this->assertSoftDeleted($stage);
    }
}
