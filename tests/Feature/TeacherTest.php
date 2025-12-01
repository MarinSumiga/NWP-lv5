<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_access_create_task_page()
    {
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        $response = $this->actingAs($teacher)->get('/tasks/create');

        $response->assertStatus(200);
    }

    public function test_student_cannot_access_create_task_page()
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->get('/tasks/create');

        $response->assertStatus(403);
    }

    public function test_teacher_can_create_task()
    {
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        $response = $this->actingAs($teacher)->post('/tasks', [
            'naziv_rada' => 'Test Rad',
            'naziv_rada_eng' => 'Test Thesis',
            'zadatak_rada' => 'Opis zadatka',
            'tip_studija' => 'diplomski',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('tasks', [
            'naziv_rada' => 'Test Rad',
            'nastavnik_id' => $teacher->id,
        ]);
    }

    public function test_language_switch()
    {
        $response = $this->get('/lang/hr');

        $response->assertRedirect();
        $this->assertEquals('hr', session('locale'));
    }
}
