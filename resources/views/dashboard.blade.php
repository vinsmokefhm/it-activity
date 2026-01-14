@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Total Tasks</div>
            <div class="text-2xl font-bold">{{ $totalTasks }}</div>
        </div>

        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">In Progress</div>
            <div class="text-2xl font-bold">{{ $inProgress }}</div>
        </div>

        <div class="bg-white border rounded p-4">
            <div class="text-sm text-gray-500">Done</div>
            <div class="text-2xl font-bold">{{ $done }}</div>
        </div>
    </div>

    <div class="mt-6 bg-white border rounded p-4">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold">Task Terbaru</h2>
            <a class="underline text-sm" href="{{ route('tasks.index') }}">Lihat semua</a>
        </div>

        <div class="space-y-2">
            @forelse($latestTasks as $t)
                <div class="p-3 border rounded flex items-center justify-between">
                    <div>
                        <a class="underline" href="{{ route('tasks.show', $t) }}">{{ $t->title }}</a>
                        <div class="text-xs text-gray-500">
                            {{ $t->status }} • {{ $t->priority }} • {{ $t->progress_current }}%
                        </div>
                    </div>
                    <div class="text-xs text-gray-500">
                        {{ $t->created_at->format('Y-m-d') }}
                    </div>
                </div>
            @empty
                <div class="text-sm text-gray-600">Belum ada task.</div>
            @endforelse
        </div>
    </div>
@endsection
