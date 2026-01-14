@extends('layouts.app')

@section('content')
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center gap-3 mb-2">
            <a href="{{ route('tasks.index') }}" class="p-2 hover:bg-slate-100 rounded-lg transition">
                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Create New Task</h1>
                <p class="text-sm text-slate-500 mt-1">Fill in the details to create a new task</p>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <form method="POST" action="{{ route('tasks.store') }}" class="p-6 space-y-6">
            @csrf

            {{-- Department Selection - HIGHLIGHTED --}}
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-5">
                <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Department *
                    <span class="ml-auto text-xs font-normal text-slate-500">Required</span>
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($departments as $key => $dept)
                        @php
                            $isIT = $key === 'Information Technology';
                            $isMIS = $key === 'Management Information & System';
                            $bgClass = $isIT ? 'bg-blue-50 border-blue-300 hover:bg-blue-100' : 'bg-purple-50 border-purple-300 hover:bg-purple-100';
                            $checkedClass = $isIT ? 'peer-checked:bg-blue-600 peer-checked:border-blue-600' : 'peer-checked:bg-purple-600 peer-checked:border-purple-600';
                            $iconColor = $isIT ? 'text-blue-600' : 'text-purple-600';
                        @endphp
                        <label class="relative flex items-center gap-3 p-4 rounded-xl border-2 cursor-pointer transition-all {{ $bgClass }} {{ old('department') == $key ? 'ring-2 ring-offset-2 ' . ($isIT ? 'ring-blue-500' : 'ring-purple-500') : '' }}">
                            <input type="radio"
                                   name="department"
                                   value="{{ $key }}"
                                   {{ old('department') == $key ? 'checked' : '' }}
                                   class="peer sr-only"
                                   required>
                            <div class="w-5 h-5 rounded-full border-2 border-slate-400 flex items-center justify-center {{ $checkedClass }}">
                                <div class="w-2 h-2 rounded-full bg-white opacity-0 peer-checked:opacity-100 transition"></div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    @if($isIT)
                                        <svg class="w-5 h-5 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                        </svg>
                                    @endif
                                    <span class="font-semibold text-slate-800">{{ $isIT ? 'IT' : 'MIS' }}</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1">{{ $dept }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('department')
                <p class="text-red-600 text-xs mt-2 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ $message }}
                </p>
                @enderror
            </div>

            {{-- Project Selection --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Project <span class="text-slate-400 font-normal">(Optional)</span>
                </label>
                <select name="project_id" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 transition">
                    <option value="">-- Select Project --</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ old('project_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
                @error('project_id')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Title --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Task Title *
                </label>
                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       placeholder="e.g., Setup new server infrastructure"
                       class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 transition"
                       required>
                @error('title')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Description <span class="text-slate-400 font-normal">(Optional)</span>
                </label>
                <textarea name="description"
                          rows="4"
                          placeholder="Describe the task in detail..."
                          class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 transition resize-none">{{ old('description') }}</textarea>
                @error('description')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Status *
                </label>
                <select name="status" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 transition" required>
                    <option value="todo" {{ old('status', 'todo') == 'todo' ? 'selected' : '' }}>📋 To Do</option>
                    <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>⚡ In Progress</option>
                    <option value="done" {{ old('status') == 'done' ? 'selected' : '' }}>✅ Done</option>
                    <option value="blocked" {{ old('status') == 'blocked' ? 'selected' : '' }}>🚫 Blocked</option>
                </select>
                @error('status')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Priority, Due Date, Estimate Hours --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Priority --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Priority *
                    </label>
                    <select name="priority" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 transition" required>
                        @foreach(['low' => '🟢 Low', 'medium' => '🟡 Medium', 'high' => '🟠 High', 'urgent' => '🔴 Urgent'] as $value => $label)
                            <option value="{{ $value }}" {{ old('priority', 'medium') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('priority')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Due Date --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Due Date
                    </label>
                    <input type="date"
                           name="due_date"
                           value="{{ old('due_date') }}"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 transition">
                    @error('due_date')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Estimate Hours --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Estimate Hours
                    </label>
                    <input type="number"
                           name="estimate_hours"
                           value="{{ old('estimate_hours') }}"
                           min="1"
                           placeholder="e.g., 8"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 transition">
                    @error('estimate_hours')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Assignee --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Assign To <span class="text-slate-400 font-normal">(Optional)</span>
                </label>
                <select name="assignee_id" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 transition">
                    <option value="">-- Select Team Member --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('assignee_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('assignee_id')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-3 pt-4 border-t border-slate-200">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium shadow-lg shadow-blue-500/30 hover:shadow-xl hover:scale-105 transition-all duration-200 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Create Task
                </button>
                <a href="{{ route('tasks.index') }}"
                   class="px-6 py-2.5 rounded-xl border-2 border-slate-300 text-slate-700 font-medium hover:bg-slate-50 transition-all duration-200 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancel
                </a>
            </div>
        </form>
    </div>

    {{-- Helper Info Card --}}
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
        <div class="flex gap-3">
            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-semibold text-blue-900 mb-1">Tips for Creating Tasks</h4>
                <ul class="text-xs text-blue-800 space-y-1">
                    <li>• Choose the correct department (IT or MIS) to organize tasks properly</li>
                    <li>• Use clear and descriptive titles for better task identification</li>
                    <li>• Set realistic due dates and estimate hours for better planning</li>
                    <li>• Assign tasks to team members for clear responsibility</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
