<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'IT-Activity') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen text-gray-900">
{{-- Background --}}
<div class="relative min-h-screen bg-gradient-to-br from-gray-950 via-gray-900 to-gray-800">

    {{-- Decorative blobs --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden -z-10">

    <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute top-40 -right-24 h-80 w-80 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-1/3 h-96 w-96 rounded-full bg-white/5 blur-3xl"></div>
    </div>

    <div class="relative min-h-screen flex">
        {{-- Left panel (branding) --}}
        <div class="hidden lg:flex lg:w-1/2 p-10">
            <div class="w-full flex flex-col justify-between rounded-3xl border border-white/10 bg-white/5 backdrop-blur p-10">

                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-16 w-16 rounded-2xl bg-white p-2 shadow-md object-contain">

                    <div>
                        <div class="text-white text-2xl font-bold tracking-tight">IT-Activity</div>
                        <div class="text-white/70 text-sm">Progress • Timetable • Task</div>
                    </div>
                </div>

                <div class="max-w-md">
                    <div class="text-white text-3xl font-semibold leading-tight">
                        Kelola aktivitas divisi dengan rapi dan terukur.
                    </div>
                    <div class="text-white/70 mt-4 text-sm leading-relaxed">
                        Catat progress harian, susun timetable, dan pantau task dalam satu tempat.
                        Cocok untuk monitoring pekerjaan tim IT.
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-3 text-sm text-white/80">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            ✅ Update progress yang tercatat (log)
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            ✅ Timetable rencana vs aktual
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            ✅ Task list yang mudah dipantau
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-white/50">
                    <div>© {{ date('Y') }} IT-Activity</div>
                    <div>MF Rosania Workspace</div>
                </div>
            </div>
        </div>

        {{-- Right panel (form) --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6">
            <div class="w-full max-w-md">
                {{-- Mobile header --}}
                <div class="lg:hidden mb-6 flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo"  class="h-14 w-14 rounded-2xl bg-white p-2 shadow-md object-contain">

                    <div>
                        <div class="text-white text-xl font-bold tracking-tight">IT-Activity</div>
                        <div class="text-white/70 text-sm">Login untuk melanjutkan</div>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/10 backdrop-blur-xl shadow-2xl shadow-black/30 p-6">
                    {{ $slot }}
                </div>

                <div class="mt-4 text-center text-xs text-white/50">
                    Gunakan akun admin default (development): <span class="text-white/70 font-medium">admin@it-activity.local</span>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
