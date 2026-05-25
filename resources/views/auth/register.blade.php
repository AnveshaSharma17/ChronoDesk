<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Create account</h2>
        <p class="text-sm mt-1" style="color:#9ca3af;">Join ChronoDesk and organize your time</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Name --}}
        <div>
            <label for="name" class="block text-xs font-semibold mb-1.5" style="color:#262626;">Full name</label>
            <input id="name" type="text" name="name" :value="old('name')"
                   required autofocus autocomplete="name"
                   class="w-full rounded-xl text-sm font-medium px-4 py-3 focus:ring-2 focus:outline-none transition-all"
                   style="background:#f5f6f7; border:none; color:#262626;">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-xs font-semibold mb-1.5" style="color:#262626;">Email address</label>
            <input id="email" type="email" name="email" :value="old('email')"
                   required autocomplete="username"
                   class="w-full rounded-xl text-sm font-medium px-4 py-3 focus:ring-2 focus:outline-none transition-all"
                   style="background:#f5f6f7; border:none; color:#262626;">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-xs font-semibold mb-1.5" style="color:#262626;">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="new-password"
                   class="w-full rounded-xl text-sm font-medium px-4 py-3 focus:ring-2 focus:outline-none transition-all"
                   style="background:#f5f6f7; border:none; color:#262626;">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold mb-1.5" style="color:#262626;">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   required autocomplete="new-password"
                   class="w-full rounded-xl text-sm font-medium px-4 py-3 focus:ring-2 focus:outline-none transition-all"
                   style="background:#f5f6f7; border:none; color:#262626;">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full py-3 rounded-full text-sm font-bold text-white transition-all hover:opacity-90 active:scale-95 mt-2"
                style="background:#262626;">
            Create account
        </button>

        {{-- Login link --}}
        <p class="text-center text-xs mt-4" style="color:#9ca3af;">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold" style="color:#b591ef;">Sign in</a>
        </p>
    </form>
</x-guest-layout>
