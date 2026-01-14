@extends('layouts.app')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold">{{ $task->title }}</h1>
            <div class="text-sm text-gray-600">
                Status: <b>{{ $task->status }}</b> • Priority: <b>{{ $task->priority }}</b> • Progress: <b>{{ $task->progress_current }}%</b>
            </div>
            <div class="text-sm text-gray-600">
                Project: {{ $task->project?->name ?? '-' }} • Due: {{ $task->due_date?->format('Y-m-d') ?? '-' }}
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('tasks.edit', $task) }}" class="px-3 py-2 rounded border text-sm">Edit</a>
            <a href="{{ route('tasks.index') }}" class="px-3 py-2 rounded border text-sm">Kembali</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
        {{-- Progress Log --}}
        <div class="bg-white rounded border p-4">
            <h2 class="font-semibold mb-3">Catat Progress</h2>
            <form method="POST" action="{{ route('tasks.progress.store', $task) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="text-sm">Tanggal</label>
                    <input type="date" name="log_date" class="w-full border rounded p-2" value="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-sm">Progress %</label>
                        <input type="number" min="0" max="100" name="progress_percent" class="w-full border rounded p-2" placeholder="0-100">
                    </div>
                    <div>
                        <label class="text-sm">Status After</label>
                        <select name="status_after" class="w-full border rounded p-2">
                            <option value="">(tidak ubah)</option>
                            @foreach(['backlog','in_progress','review','done','blocked'] as $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-sm">Catatan</label>
                    <textarea name="notes" class="w-full border rounded p-2" rows="3" required></textarea>
                </div>
                <button class="px-3 py-2 rounded bg-black text-white text-sm" type="submit">Simpan Log</button>
            </form>

            <hr class="my-4">

            <h3 class="font-semibold mb-2">Riwayat Progress</h3>
            <div class="space-y-2">
                @forelse($task->progressLogs->sortByDesc('log_date') as $log)
                    <div class="p-3 border rounded">
                        <div class="text-sm">
                            <b>{{ $log->log_date->format('Y-m-d') }}</b>
                            • {{ $log->progress_percent !== null ? $log->progress_percent.'%' : '-' }}
                            • {{ $log->status_after ?? '-' }}
                        </div>
                        <div class="text-sm text-gray-700">{{ $log->notes }}</div>
                    </div>
                @empty
                    <div class="text-sm text-gray-600">Belum ada log.</div>
                @endforelse
            </div>
        </div>

        {{-- Timetable --}}
        <div class="bg-white rounded border p-4">
            <h2 class="font-semibold mb-3">Timetable</h2>
            <form method="POST" action="{{ route('tasks.schedules.store', $task) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="text-sm">Label (opsional)</label>
                    <input name="label" class="w-full border rounded p-2" placeholder="mis: Phase 1 / Deploy" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-sm">Planned Start</label>
                        <input type="datetime-local" name="planned_start" class="w-full border rounded p-2" />
                    </div>
                    <div>
                        <label class="text-sm">Planned End</label>
                        <input type="datetime-local" name="planned_end" class="w-full border rounded p-2" />
                    </div>
                </div>
                <button class="px-3 py-2 rounded bg-black text-white text-sm" type="submit">Tambah Timetable</button>
            </form>

            <hr class="my-4">

            <h3 class="font-semibold mb-2">Daftar Timetable</h3>
            <div class="space-y-2">
                @forelse($task->schedules->sortByDesc('planned_start') as $s)
                    <div class="p-3 border rounded flex items-start justify-between gap-3">
                        <div class="text-sm">
                            <div><b>{{ $s->label ?? 'Schedule' }}</b></div>
                            <div class="text-gray-600">
                                Plan: {{ $s->planned_start?->format('Y-m-d H:i') ?? '-' }}
                                → {{ $s->planned_end?->format('Y-m-d H:i') ?? '-' }}
                            </div>
                        </div>
                        <form method="POST" action="{{ route('tasks.schedules.destroy', $s) }}"
                              onsubmit="return confirm('Hapus timetable ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 underline text-sm" type="submit">Hapus</button>
                        </form>
                    </div>
                @empty
                    <div class="text-sm text-gray-600">Belum ada timetable.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
