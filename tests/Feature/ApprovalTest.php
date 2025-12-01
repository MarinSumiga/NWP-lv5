<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_view_applications()
    {
        $teacher = User::factory()->create(['role' => 'nastavnik']);
        $student = User::factory()->create(['role' => 'student']);

        $task = Task::create([
            'naziv_rada' => 'Task',
            'naziv_rada_eng' => 'Task Eng',
            'zadatak_rada' => 'Description',
            'tip_studija' => 'diplomski',
            'nastavnik_id' => $teacher->id,
        ]);

        $task->applications()->create(['student_id' => $student->id]);

        $response = $this->actingAs($teacher)->get('/tasks/applications');

        $response->assertStatus(200);
        $response->assertSee($student->name);
    }

    public function test_teacher_can_approve_application()
    {
        $teacher = User::factory()->create(['role' => 'nastavnik']);
        $student = User::factory()->create(['role' => 'student']);

        $task = Task::create([
            'naziv_rada' => 'Task',
            'naziv_rada_eng' => 'Task Eng',
            'zadatak_rada' => 'Description',
            'tip_studija' => 'diplomski',
            'nastavnik_id' => $teacher->id,
        ]);

        $task->applications()->create(['student_id' => $student->id]);

        $response = $this->actingAs($teacher)->post("/tasks/{$task->id}/approve/{$student->id}");

        $response->assertRedirect();
        $this->assertEquals($student->id, $task->fresh()->student_id);
        $this->assertDatabaseEmpty('task_applications');
    }
}
