<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-white text-2xl font-semibold tracking-tight">Masuk</h1>
        <p class="text-white/70 text-sm mt-1">
            Silakan login untuk mengelola task dan mencatat progress.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-white/80" />
            <x-text-input
                id="email"
                class="block mt-1 w-full rounded-xl border-white/10 bg-white/10 text-white placeholder:text-white/40 focus:border-white/20 focus:ring-white/20"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="admin@it-activity.local"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" class="text-white/80" />
                @if (Route::has('password.request'))
                    <a class="text-sm text-white/70 hover:text-white underline"
                       href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <x-text-input
                id="password"
                class="block mt-1 w-full rounded-xl border-white/10 bg-white/10 text-white placeholder:text-white/40 focus:border-white/20 focus:ring-white/20"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox"
                       class="rounded border-white/20 bg-white/10 text-white focus:ring-white/30"
                       name="remember">
                <span class="text-sm text-white/70">Ingat saya</span>
            </label>

            @if (Route::has('register'))
                <a class="text-sm text-white/70 hover:text-white underline"
                   href="{{ route('register') }}">
                    Buat akun
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-xl bg-white text-gray-900 font-semibold hover:bg-white/90 transition">
                Masuk
            </button>
        </div>

        <div class="pt-2 text-xs text-white/50">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                <div class="text-white/70 font-medium mb-1">Akun Admin (dev)</div>
                <div>Email: <span class="text-white/80">admin@it-activity.local</span></div>
                <div>Password: <span class="text-white/80">admin123</span></div>
            </div>
        </div>
    </form>
</x-guest-layout>
