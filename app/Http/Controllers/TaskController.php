<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Task::class);

        $tasks = Task::visibleTo($request->user())
            ->with(['assignee', 'department'])
            ->latest()
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);

        $task->load(['assignee', 'creator', 'department']);

        return view('tasks.show', compact('task'));
    }
}
