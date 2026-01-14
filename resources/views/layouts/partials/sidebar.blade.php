@php
    $navClass = function (string $pattern) {
        return request()->routeIs($pattern)
            ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/30 scale-105'
            : 'text-slate-300 hover:bg-slate-800/50 hover:text-white';
    };

    $iconClass = function (string $pattern) {
        return request()->routeIs($pattern)
            ? 'bg-white/20 text-white'
            : 'bg-slate-800 text-slate-400 group-hover:bg-slate-700 group-hover:text-white';
    };
@endphp

<aside class="hidden md:flex md:w-64 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 text-slate-100 flex-col border-r border-slate-800/50 shadow-2xl">
    {{-- Brand dengan animasi --}}
    <div class="px-5 py-5 border-b border-slate-800/50 flex items-center gap-3 bg-slate-900/50">
        <div class="flex items-center gap-3 group">
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl blur opacity-50 group-hover:opacity-75 transition"></div>
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo"
                    class="relative h-12 w-12 rounded-xl bg-white p-2 shadow-lg object-contain transform group-hover:scale-105 transition">
            </div>
            <div>
                <div class="text-lg font-bold leading-tight bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">
                    IT-Activity
                </div>
                <div class="text-xs text-slate-400 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Divisi IT
                </div>
            </div>
        </div>
    </div>

    {{-- Navigation dengan icon modern --}}
    <nav class="flex-1 px-3 py-6 space-y-2 text-sm overflow-y-auto">
        <a href="{{ route('dashboard') }}"
           class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ $navClass('dashboard') }}">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg transition-all {{ $iconClass('dashboard') }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </span>
            <span class="font-medium">Dashboard</span>
        </a>

        <a href="{{ route('tasks.index') }}"
           class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ $navClass('tasks.*') }}">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg transition-all {{ $iconClass('tasks.*') }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </span>
            <span class="font-medium">Tasks</span>
        </a>

        <a href="{{ route('projects.index') }}"
           class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ $navClass('projects.*') }}">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg transition-all {{ $iconClass('projects.*') }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </span>
            <span class="font-medium">Projects</span>
        </a>

        <a href="{{ route('profile.edit') }}"
           class="group flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ $navClass('profile.edit') }}">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg transition-all {{ $iconClass('profile.edit') }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </span>
            <span class="font-medium">Profile</span>
        </a>
    </nav>

    {{-- Quick Stats Mini Card --}}
    <div class="px-3 py-3 mx-3 mb-3 rounded-xl bg-gradient-to-br from-blue-600/20 to-indigo-600/20 border border-blue-500/20">
        <div class="text-xs font-semibold text-blue-300 mb-2">Quick Stats</div>
        <div class="space-y-1.5">
            <div class="flex justify-between text-xs">
                <span class="text-slate-400">Active Tasks</span>
                <span class="text-white font-semibold">12</span>
            </div>
            <div class="flex justify-between text-xs">
                <span class="text-slate-400">Projects</span>
                <span class="text-white font-semibold">5</span>
            </div>
        </div>
    </div>

    {{-- Footer sidebar dengan style baru --}}
    <div class="px-5 py-4 border-t border-slate-800/50 bg-slate-900/50">
        <div class="text-[11px] text-slate-500 space-y-0.5">
            <div class="flex items-center gap-1.5">
                <svg class="w-3 h-3 text-slate-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                </svg>
                <span class="text-slate-400">© {{ date('Y') }} IT-Activity</span>
            </div>
            <div class="text-slate-600 ml-4">MF Rosania Workspace</div>
        </div>
    </div>
</aside>
