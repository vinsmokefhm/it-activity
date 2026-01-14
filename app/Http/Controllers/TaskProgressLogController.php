<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskProgressLogController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $validated = $request->validate([
            'log_date' => 'required|date',
            'progress_percent' => 'nullable|integer|min:0|max:100',
            'status_after' => 'nullable|in:backlog,in_progress,review,done,blocked',
            'notes' => 'required|string',
        ]);

        DB::transaction(function () use ($validated, $task) {

            $log = $task->progressLogs()->create([
                ...$validated,
                'created_by' => auth()->id(),
            ]);

            if (isset($validated['progress_percent'])) {
                $task->update([
                    'progress_current' => $validated['progress_percent'],
                ]);
            }

            if (isset($validated['status_after'])) {
                $task->update([
                    'status' => $validated['status_after'],
                ]);
            }
        });

        return back()->with('success', 'Progress berhasil dicatat');
    }
}
