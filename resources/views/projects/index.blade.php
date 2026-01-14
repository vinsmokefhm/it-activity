@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Projects</h1>
        <a href="{{ route('projects.create') }}" class="px-3 py-2 rounded bg-black text-white text-sm">+ Project</a>
    </div>

    <div class="bg-white rounded border overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
            <tr class="text-left">
                <th class="p-3">Code</th>
                <th class="p-3">Name</th>
                <th class="p-3">Status</th>
                <th class="p-3"></th>
            </tr>
            </thead>
            <tbody>
            @forelse($projects as $p)
                <tr class="border-t">
                    <td class="p-3">{{ $p->code }}</td>
                    <td class="p-3">
                        <a class="underline" href="{{ route('projects.show', $p) }}">{{ $p->name }}</a>
                    </td>
                    <td class="p-3">{{ $p->status }}</td>
                    <td class="p-3 text-right">
                        <a class="underline mr-2" href="{{ route('projects.edit', $p) }}">Edit</a>
                        <form class="inline" method="POST" action="{{ route('projects.destroy', $p) }}"
                              onsubmit="return confirm('Hapus project ini?')">
                            @csrf @method('DELETE')
                            <button class="underline text-red-600" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td class="p-3" colspan="4">Belum ada project.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
