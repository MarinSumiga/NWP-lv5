<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_available_tasks()
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        Task::create([
            'naziv_rada' => 'Available Task',
            'naziv_rada_eng' => 'Available Task Eng',
            'zadatak_rada' => 'Task Description',
            'tip_studija' => 'diplomski',
            'nastavnik_id' => $teacher->id,
        ]);

        $response = $this->actingAs($student)->get('/student/tasks');

        $response->assertStatus(200);
        $response->assertSee('Available Task');
    }

    public function test_student_cannot_see_assigned_tasks()
    {
        $student = User::factory()->create(['role' => 'student']);
        $otherStudent = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        Task::create([
            'naziv_rada' => 'Assigned Task',
            'naziv_rada_eng' => 'Assigned Task Eng',
            'zadatak_rada' => 'Task Description',
            'tip_studija' => 'diplomski',
            'nastavnik_id' => $teacher->id,
            'student_id' => $otherStudent->id,
        ]);

        $response = $this->actingAs($student)->get('/student/tasks');

        $response->assertStatus(200);
        $response->assertDontSee('Assigned Task');
    }

    public function test_student_can_apply_for_task()
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        $task = Task::create([
            'naziv_rada' => 'Task to Apply',
            'naziv_rada_eng' => 'Task to Apply Eng',
            'zadatak_rada' => 'Task Description',
            'tip_studija' => 'diplomski',
            'nastavnik_id' => $teacher->id,
        ]);

        $response = $this->actingAs($student)->post("/tasks/{$task->id}/apply");

        $response->assertRedirect(route('student.tasks.index'));
        $this->assertEquals($student->id, $task->fresh()->student_id);
    }

    public function test_student_cannot_apply_for_assigned_task()
    {
        $student = User::factory()->create(['role' => 'student']);
        $otherStudent = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        $task = Task::create([
            'naziv_rada' => 'Assigned Task',
            'naziv_rada_eng' => 'Assigned Task Eng',
            'zadatak_rada' => 'Task Description',
            'tip_studija' => 'diplomski',
            'nastavnik_id' => $teacher->id,
            'student_id' => $otherStudent->id,
        ]);

        $response = $this->actingAs($student)->post("/tasks/{$task->id}/apply");

        $response->assertRedirect();
        $this->assertEquals($otherStudent->id, $task->fresh()->student_id);
    }
}
