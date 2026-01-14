@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Buat Project</h1>

    <form method="POST" action="{{ route('projects.store') }}" class="bg-white p-4 rounded border space-y-4">
        @csrf
        <div>
            <label class="text-sm">Code</label>
            <input name="code" class="w-full border rounded p-2" value="{{ old('code') }}" required>
        </div>
        <div>
            <label class="text-sm">Name</label>
            <input name="name" class="w-full border rounded p-2" value="{{ old('name') }}" required>
        </div>
        <div>
            <label class="text-sm">Status</label>
            <select name="status" class="w-full border rounded p-2">
                @foreach(['planning','active','on_hold','done'] as $v)
                    <option value="{{ $v }}" @selected(old('status','active')==$v)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <button class="px-3 py-2 rounded bg-black text-white text-sm" type="submit">Simpan</button>
    </form>

@endsection
