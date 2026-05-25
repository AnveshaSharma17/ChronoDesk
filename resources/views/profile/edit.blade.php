<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl" style="color:#262626;">Profile</h2>
    </x-slot>

    <div class="p-5 lg:p-7 space-y-5 max-w-2xl">

        <div>
            <h1 class="text-2xl font-bold" style="color:#262626;">Your Profile</h1>
            <p class="text-sm mt-0.5" style="color:#9ca3af;">Manage your account settings and preferences</p>
        </div>

        {{-- Update Profile Information --}}
        <div class="bg-white rounded-3xl shadow-soft p-7">
            <h2 class="text-base font-bold mb-1" style="color:#262626;">Profile Information</h2>
            <p class="text-xs mb-5" style="color:#9ca3af;">Update your name and email address.</p>
            @include('profile.partials.update-profile-information-form')
        </div>

        {{-- Update Password --}}
        <div class="bg-white rounded-3xl shadow-soft p-7">
            <h2 class="text-base font-bold mb-1" style="color:#262626;">Update Password</h2>
            <p class="text-xs mb-5" style="color:#9ca3af;">Use a long, random password to stay secure.</p>
            @include('profile.partials.update-password-form')
        </div>

        {{-- Delete Account --}}
        <div class="bg-white rounded-3xl shadow-soft p-7">
            <h2 class="text-base font-bold mb-1" style="color:#e11d48;">Danger Zone</h2>
            <p class="text-xs mb-5" style="color:#9ca3af;">Once deleted, all data will be permanently removed.</p>
            @include('profile.partials.delete-user-form')
        </div>

    </div>
</x-app-layout>
