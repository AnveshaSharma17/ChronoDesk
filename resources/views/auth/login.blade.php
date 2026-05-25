<x-guest-layout>
    {{-- Session Status --}}
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
        <p class="text-sm mt-1" style="color:#9ca3af;">Sign in to your ChronoDesk account</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-xs font-semibold mb-1.5" style="color:#262626;">Email address</label>
            <input id="email" type="email" name="email" :value="old('email')"
                   required autofocus autocomplete="username"
                   class="w-full rounded-xl text-sm font-medium px-4 py-3 focus:ring-2 focus:outline-none transition-all"
                   style="background:#f5f6f7; border:none; color:#262626; focus-ring-color:#b591ef;">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-xs font-semibold mb-1.5" style="color:#262626;">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   class="w-full rounded-xl text-sm font-medium px-4 py-3 focus:ring-2 focus:outline-none transition-all"
                   style="background:#f5f6f7; border:none; color:#262626;">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        {{-- Remember + Forgot --}}
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="w-4 h-4 rounded" style="accent-color:#b591ef;">
                <span class="text-xs font-medium" style="color:#6b7280;">Remember me</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-xs font-semibold transition-colors"
                   style="color:#b591ef;">Forgot password?</a>
            @endif
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full py-3 rounded-full text-sm font-bold text-white transition-all hover:opacity-90 active:scale-95 mt-2"
                style="background:#262626;">
            Sign in
        </button>

        {{-- Register link --}}
        @if (Route::has('register'))
            <p class="text-center text-xs mt-4" style="color:#9ca3af;">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-semibold" style="color:#b591ef;">Create one</a>
            </p>
        @endif
    </form>
</x-guest-layout>
