<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $tasks = Task::whereNull('student_id')->get();
        $appliedTasks = auth()->user()->applications()->with('task')->orderBy('priority')->get();
        $appliedTaskIds = $appliedTasks->pluck('task_id')->toArray();
        return view('student.tasks.index', compact('tasks', 'appliedTasks', 'appliedTaskIds'));
    }

    public function apply(Request $request, Task $task)
    {
        if ($task->student_id) {
            return redirect()->back()->with('error', __('Task already assigned.'));
        }

        if ($task->applications()->where('student_id', auth()->id())->exists()) {
            return redirect()->back()->with('error', __('You have already applied for this task.'));
        }

        $currentApplicationsCount = auth()->user()->applications()->count();
        if ($currentApplicationsCount >= 5) {
            return redirect()->back()->with('error', __('You can apply for a maximum of 5 tasks.'));
        }

        $task->applications()->create([
            'student_id' => auth()->id(),
            'priority' => $currentApplicationsCount + 1
        ]);

        return redirect()->route('student.tasks.index')->with('success', __('Successfully applied for task.'));
    }

    public function unapply(Request $request, Task $task)
    {
        $application = $task->applications()->where('student_id', auth()->id())->first();

        if ($application) {
            $application->delete();
            // Reorder remaining priorities
            $remainingApps = auth()->user()->applications()->orderBy('priority')->get();
            foreach ($remainingApps as $index => $app) {
                $app->update(['priority' => $index + 1]);
            }
            return redirect()->back()->with('success', __('Successfully unapplied from task.'));
        }

        return redirect()->back()->with('error', __('You have not applied for this task.'));
    }

    public function updatePriorities(Request $request)
    {
        $request->validate([
            'applications' => 'required|array',
            'applications.*.id' => 'required|exists:task_applications,id',
            'applications.*.priority' => 'required|integer|min:1|max:5',
        ]);

        foreach ($request->applications as $appData) {
            $application = auth()->user()->applications()->find($appData['id']);
            if ($application) {
                $application->update(['priority' => $appData['priority']]);
            }
        }

        return response()->json(['success' => true]);
    }
}
