<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with(['project', 'assignee', 'creator']);

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by assignee
        if ($request->filled('assignee_id')) {
            $query->where('assignee_id', $request->assignee_id);
        }

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter overdue tasks
        if ($request->boolean('overdue')) {
            $query->where('due_date', '<', now())
                ->where('status', '!=', 'done');
        }

        $tasks = $query->latest()->paginate(15)->withQueryString();

        // Get filter options
        $departments = Task::getDepartments();
        $assignees = User::all();

        // Get statistics for dashboard cards
        $stats = [
            'total' => Task::count(),
            'todo' => Task::where('status', 'todo')->count(),
            'in_progress' => Task::where('status', 'in_progress')->count(),
            'done' => Task::where('status', 'done')->count(),
            'overdue' => Task::where('due_date', '<', now())
                ->where('status', '!=', 'done')
                ->count(),
            'it_tasks' => Task::where('department', 'Information Technology')->count(),
            'mis_tasks' => Task::where('department', 'Management Information & System')->count(),
        ];

        return view('tasks.index', compact('tasks', 'departments', 'assignees', 'stats'));
    }

    public function create()
    {
        $projects = Project::all();
        $departments = Task::getDepartments();
        $users = User::all();

        return view('tasks.create', compact('projects', 'departments', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'nullable|exists:projects,id',
            'department' => 'required|in:' . implode(',', array_keys(Task::getDepartments())),
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:todo,in_progress,done,blocked',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'assignee_id' => 'nullable|exists:users,id',
            'estimate_hours' => 'nullable|integer|min:1',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['progress_current'] = 0;

        $task = Task::create($validated);

        // Log activity
        $task->activities()->create([
            'actor_id' => auth()->id(),
            'type' => 'created',
            'meta' => [
                'message' => 'Task created',
            ],
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task berhasil dibuat! 🎉');
    }

    public function show(Task $task)
    {
        $task->load([
            'project',
            'assignee',
            'creator',
            'progressLogs.creator',
            'schedules',
            'activities.actor'
        ]);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $projects = Project::all();
        $departments = Task::getDepartments();
        $users = User::all();

        return view('tasks.edit', compact('task', 'projects', 'departments', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'project_id' => 'nullable|exists:projects,id',
            'department' => 'required|in:' . implode(',', array_keys(Task::getDepartments())),
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:todo,in_progress,done,blocked',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'assignee_id' => 'nullable|exists:users,id',
            'estimate_hours' => 'nullable|integer|min:1',
            'progress_current' => 'nullable|integer|min:0|max:100',
        ]);

        // Track changes for activity log
        $changes = [];
        foreach ($validated as $key => $value) {
            if ($task->$key != $value) {
                $changes[$key] = [
                    'old' => $task->$key,
                    'new' => $value,
                ];
            }
        }

        $task->update($validated);

        // Log activity if there are changes
        if (!empty($changes)) {
            $task->activities()->create([
                'actor_id' => auth()->id(),
                'type' => 'updated',
                'meta' => [
                    'message' => 'Task updated',
                    'changes' => $changes,
                ],
            ]);
        }

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task berhasil diperbarui! ✅');
    }

    public function destroy(Task $task)
    {
        // Log activity before deletion
        $task->activities()->create([
            'actor_id' => auth()->id(),
            'type' => 'deleted',
            'meta' => [
                'message' => 'Task deleted',
                'task_title' => $task->title,
            ],
        ]);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task berhasil dihapus! 🗑️');
    }

    /**
     * Update task progress
     */
    public function updateProgress(Request $request, Task $task)
    {
        $validated = $request->validate([
            'progress_percent' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        // Update task progress
        $task->update(['progress_current' => $validated['progress_percent']]);

        // Create progress log
        $task->progressLogs()->create([
            'log_date' => now(),
            'progress_percent' => $validated['progress_percent'],
            'status_after' => $task->status,
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        // Auto-update status based on progressll
        if ($validated['progress_percent'] == 0) {
            $task->update(['status' => Task::STATUS_TODO]);
        } elseif ($validated['progress_percent'] == 100) {
            $task->update(['status' => Task::STATUS_DONE]);
        } elseif ($validated['progress_percent'] > 0 && $validated['progress_percent'] < 100) {
            $task->update(['status' => Task::STATUS_IN_PROGRESS]);
        }

        return back()->with('success', 'Progress berhasil diupdate! 📊');
    }
}
