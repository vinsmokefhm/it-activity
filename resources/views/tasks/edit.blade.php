@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Edit Task</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}" class="bg-white p-4 rounded border space-y-4">
        @csrf @method('PUT')

        <div>
            <label class="text-sm">Title</label>
            <input name="title" class="w-full border rounded p-2" value="{{ old('title', $task->title) }}" required />
        </div>

        <div>
            <label class="text-sm">Status</label>
            <select name="status" class="w-full border rounded p-2" required>
                @foreach(['backlog','in_progress','review','done','blocked'] as $v)
                    <option value="{{ $v }}" @selected(old('status', $task->status)==$v)>{{ $v }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm">Priority</label>
            <select name="priority" class="w-full border rounded p-2" required>
                @foreach(['low','medium','high','urgent'] as $v)
                    <option value="{{ $v }}" @selected(old('priority', $task->priority)==$v)>{{ $v }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="text-sm">Due Date</label>
            <input type="date" name="due_date" class="w-full border rounded p-2"
                   value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" />
        </div>

        <div class="flex gap-2">
            <button class="px-3 py-2 rounded bg-black text-white text-sm" type="submit">Update</button>
            <a href="{{ route('tasks.show', $task) }}" class="px-3 py-2 rounded border text-sm">Kembali</a>
        </div>
    </form>
@endsection
