<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnapplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_unapply_from_task()
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);
        $task = Task::factory()->create(['nastavnik_id' => $teacher->id]);

        $this->actingAs($student)->post("/tasks/{$task->id}/apply");
        $this->assertEquals(1, $student->applications()->count());

        $response = $this->actingAs($student)->post("/tasks/{$task->id}/unapply");
        $response->assertSessionHas('success');
        $this->assertEquals(0, $student->applications()->count());
    }

    public function test_priorities_are_reordered_after_unapply()
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'nastavnik']);
        $tasks = Task::factory()->count(3)->create(['nastavnik_id' => $teacher->id]);

        foreach ($tasks as $task) {
            $this->actingAs($student)->post("/tasks/{$task->id}/apply");
        }

        // Unapply from the 2nd task (priority 2)
        $this->actingAs($student)->post("/tasks/{$tasks[1]->id}/unapply");

        $this->assertEquals(2, $student->applications()->count());

        // Check if remaining tasks have correct priorities (1 and 2)
        $app1 = $student->applications()->where('task_id', $tasks[0]->id)->first();
        $app3 = $student->applications()->where('task_id', $tasks[2]->id)->first();

        $this->assertEquals(1, $app1->priority);
        $this->assertEquals(2, $app3->priority);
    }
}
