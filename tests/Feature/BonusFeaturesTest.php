<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BonusFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_cannot_apply_for_more_than_5_tasks()
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        $tasks = Task::factory()->count(6)->create([
            'nastavnik_id' => $teacher->id,
            'tip_studija' => 'diplomski'
        ]);

        foreach ($tasks->take(5) as $task) {
            $this->actingAs($student)->post("/tasks/{$task->id}/apply");
        }

        $response = $this->actingAs($student)->post("/tasks/{$tasks->last()->id}/apply");
        $response->assertSessionHas('error');
        $this->assertEquals(5, $student->applications()->count());
    }

    public function test_priority_is_assigned_correctly()
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        $tasks = Task::factory()->count(3)->create([
            'nastavnik_id' => $teacher->id,
            'tip_studija' => 'diplomski'
        ]);

        foreach ($tasks as $index => $task) {
            $this->actingAs($student)->post("/tasks/{$task->id}/apply");
            $this->assertEquals($index + 1, $student->applications()->where('task_id', $task->id)->first()->priority);
        }
    }

    public function test_teacher_cannot_approve_non_priority_1_application()
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        $task1 = Task::factory()->create(['nastavnik_id' => $teacher->id, 'tip_studija' => 'diplomski']);
        $task2 = Task::factory()->create(['nastavnik_id' => $teacher->id, 'tip_studija' => 'diplomski']);

        $this->actingAs($student)->post("/tasks/{$task1->id}/apply"); // Priority 1
        $this->actingAs($student)->post("/tasks/{$task2->id}/apply"); // Priority 2

        $response = $this->actingAs($teacher)->post("/tasks/{$task2->id}/approve/{$student->id}");
        $response->assertSessionHas('error');
        $this->assertNull($task2->fresh()->student_id);
    }

    public function test_teacher_can_approve_priority_1_application()
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        $task = Task::factory()->create(['nastavnik_id' => $teacher->id, 'tip_studija' => 'diplomski']);

        $this->actingAs($student)->post("/tasks/{$task->id}/apply"); // Priority 1

        $response = $this->actingAs($teacher)->post("/tasks/{$task->id}/approve/{$student->id}");
        $response->assertSessionHas('success');
        $this->assertEquals($student->id, $task->fresh()->student_id);
    }

    public function test_student_can_reorder_priorities()
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);

        $task1 = Task::factory()->create(['nastavnik_id' => $teacher->id, 'tip_studija' => 'diplomski']);
        $task2 = Task::factory()->create(['nastavnik_id' => $teacher->id, 'tip_studija' => 'diplomski']);

        $this->actingAs($student)->post("/tasks/{$task1->id}/apply"); // Priority 1
        $this->actingAs($student)->post("/tasks/{$task2->id}/apply"); // Priority 2

        $app1 = $student->applications()->where('task_id', $task1->id)->first();
        $app2 = $student->applications()->where('task_id', $task2->id)->first();

        $response = $this->actingAs($student)->postJson(route('student.tasks.update-priorities'), [
            'applications' => [
                ['id' => $app1->id, 'priority' => 2],
                ['id' => $app2->id, 'priority' => 1],
            ]
        ]);

        $response->assertOk();
        $this->assertEquals(2, $app1->fresh()->priority);
        $this->assertEquals(1, $app2->fresh()->priority);
    }
}
