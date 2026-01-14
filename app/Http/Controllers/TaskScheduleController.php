<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskSchedule;
use Illuminate\Http\Request;

class TaskScheduleController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $validated = $request->validate([
            'label' => 'nullable|string|max:100',
            'planned_start' => 'nullable|date',
            'planned_end' => 'nullable|date|after_or_equal:planned_start',
        ]);

        $task->schedules()->create($validated);

        return back()->with('success', 'Timetable berhasil ditambahkan');
    }

    public function destroy(TaskSchedule $schedule)
    {
        $schedule->delete();
        return back()->with('success', 'Timetable dihapus');
    }
}
