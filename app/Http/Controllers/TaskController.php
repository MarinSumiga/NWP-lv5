<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'naziv_rada' => 'required|string|max:255',
            'naziv_rada_eng' => 'required|string|max:255',
            'zadatak_rada' => 'required|string',
            'tip_studija' => 'required|in:stručni,preddiplomski,diplomski',
        ]);

        Task::create([
            'naziv_rada' => $request->naziv_rada,
            'naziv_rada_eng' => $request->naziv_rada_eng,
            'zadatak_rada' => $request->zadatak_rada,
            'tip_studija' => $request->tip_studija,
            'nastavnik_id' => Auth::id(),
        ]);

        return redirect()->route('dashboard')->with('success', __('Task created successfully.'));
    }

    public function applications()
    {
        $tasks = Task::where('nastavnik_id', Auth::id())
            ->has('applications')
            ->with('applications.student')
            ->get();

        return view('tasks.applications', compact('tasks'));
    }

    public function approve(Task $task, User $student)
    {
        if ($task->nastavnik_id !== Auth::id()) {
            abort(403);
        }

        $application = $task->applications()->where('student_id', $student->id)->firstOrFail();

        if ($application->priority !== 1) {
            return redirect()->back()->with('error', __('You can only approve the student\'s first priority task.'));
        }

        $task->update(['student_id' => $student->id]);
        $task->applications()->delete(); // Remove all applications after approval

        return redirect()->back()->with('success', __('Student approved successfully.'));
    }
}
