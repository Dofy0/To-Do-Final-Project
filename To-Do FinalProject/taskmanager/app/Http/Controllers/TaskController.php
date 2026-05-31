<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display the main workspace dashboard.
     */
    public function index(Request $request)
    {
        $categories = Category::all();

        // Build base query with eager loading
        $query = Task::with('category');

        // Filter by category (optional)
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Sort (default: due_date asc)
        $sort = $request->get('sort', 'due_date');
        if ($sort === 'due_date') {
            $query->orderBy('due_date', 'asc');
        } elseif ($sort === 'title') {
            $query->orderBy('title', 'asc');
        } elseif ($sort === 'created_at') {
            $query->orderBy('created_at', 'desc');
        }

        $allTasks   = $query->get();
        $pending    = $allTasks->where('status', 'pending');
        $completed  = $allTasks->where('status', 'completed');

        return view('tasks.index', compact('pending', 'completed', 'categories'));
    }

    /**
     * Show the create task form.
     */
    public function create()
    {
        $categories = Category::all();
        return view('tasks.create', compact('categories'));
    }

    /**
     * Store a new task.
     */
    public function store(StoreTaskRequest $request)
    {
        Task::create($request->validated());

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    /**
     * Show the edit form.
     */
    public function edit(Task $task)
    {
        $categories = Category::all();
        return view('tasks.edit', compact('task', 'categories'));
    }

    /**
     * Update an existing task.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    /**
     * Toggle task status between pending and completed.
     */
    public function toggle(Task $task)
    {
        $task->status = $task->status === 'pending' ? 'completed' : 'pending';
        $task->save();

        $message = $task->status === 'completed'
            ? "\"$task->title\" marked as completed! 🎉"
            : "\"$task->title\" moved back to pending.";

        return redirect()->route('tasks.index')->with('success', $message);
    }

    /**
     * Permanently delete a task.
     */
    public function destroy(Task $task)
    {
        $title = $task->title;
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', "\"$title\" has been deleted.");
    }
}
