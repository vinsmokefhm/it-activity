<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'IT-Activity') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slideIn { animation: slideIn 0.3s ease-out; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 text-slate-900 antialiased">

<div class="min-h-screen flex">
    {{-- Sidebar kiri --}}
    @include('layouts.partials.sidebar')

    {{-- Area kanan (header + content) --}}
    <div class="flex-1 flex flex-col min-h-screen">

        {{-- Top bar dengan gradient modern --}}
        <header class="bg-white/80 backdrop-blur-xl border-b border-slate-200/60 shadow-sm sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <div class="flex flex-col">
                    <span class="text-xs uppercase tracking-[0.2em] font-semibold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                        IT-Activity Panel
                    </span>
                    <span class="text-sm text-slate-600 mt-0.5">
                        Monitoring progress & timetable divisi
                    </span>
                </div>

                <div class="flex items-center gap-4">
                    {{-- User Info Card --}}
                    <div class="flex items-center gap-3 bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl px-4 py-2.5 border border-slate-200/60 shadow-sm">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm shadow-md">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-semibold text-slate-800">
                                {{ auth()->user()->name ?? 'User' }}
                            </div>
                            <div class="text-xs text-slate-500 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Admin IT
                            </div>
                        </div>
                    </div>

                    {{-- Logout Button --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="group relative px-4 py-2.5 rounded-xl font-medium text-sm text-slate-700 bg-white border border-slate-300 hover:border-red-400 hover:bg-red-50 hover:text-red-600 transition-all duration-200 shadow-sm hover:shadow">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Logout
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Main content --}}
        <main class="flex-1 overflow-auto">
            <div class="max-w-7xl mx-auto px-6 py-8 space-y-6">
                {{-- Flash messages dengan animasi --}}
                @if (session('success'))
                    <div class="animate-slideIn rounded-xl border border-emerald-300 bg-gradient-to-r from-emerald-50 to-emerald-100 px-5 py-4 text-sm text-emerald-800 shadow-sm flex items-start gap-3">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <strong class="font-semibold">Success!</strong>
                            <p class="mt-0.5">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="animate-slideIn rounded-xl border border-rose-300 bg-gradient-to-r from-rose-50 to-rose-100 px-5 py-4 text-sm text-rose-800 shadow-sm">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <strong class="font-semibold">Oops! There were some errors:</strong>
                                <ul class="list-disc pl-5 space-y-1 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Halaman utama --}}
                @yield('content')
            </div>
        </main>

        {{-- Footer --}}
        <footer class="bg-white/60 backdrop-blur-sm border-t border-slate-200/60 py-4">
            <div class="max-w-7xl mx-auto px-6 text-center text-xs text-slate-500">
                © {{ date('Y') }} IT-Activity • MF Rosania Workspace
            </div>
        </footer>
    </div>
</div>

</body>
</html>
