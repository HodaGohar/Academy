<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Curriculum;
use App\Models\Stage;

class CurriculumModelTest extends TestCase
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

    public function test_curriculum_has_many_stages()
    {
        $curriculum = Curriculum::factory()->create();
        $stage1 = Stage::factory()->create(['curriculum_id' => $curriculum->id]);
        $stage2 = Stage::factory()->create(['curriculum_id' => $curriculum->id]);
        $this->assertCount(2, $curriculum->stages);
        $this->assertTrue($curriculum->stages->contains($stage1));
        $this->assertTrue($curriculum->stages->contains($stage2));
    }

    public function test_curriculum_soft_delete()
    {
        $curriculum = Curriculum::factory()->create();
        $curriculum->delete();
        $this->assertSoftDeleted($curriculum);
    }
}
