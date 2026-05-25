<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ChronoDesk') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased overflow-hidden h-screen">
        <div class="flex h-full">

            {{-- ── LEFT: Dark branding panel ─────────────────── --}}
            <div class="hidden lg:flex lg:flex-col lg:w-[42%] relative overflow-hidden" style="background:#2d1e69;">
                {{-- Orb blobs --}}
                <div class="sidebar-orb sidebar-orb-1"></div>
                <div class="sidebar-orb sidebar-orb-2"></div>
                <div class="sidebar-orb sidebar-orb-3"></div>

                {{-- Content --}}
                <div class="relative z-10 flex flex-col h-full p-12">
                    {{-- Logo --}}
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl flex items-center justify-center"
                             style="background:rgba(181,145,239,0.25); border:1px solid rgba(181,145,239,0.4);">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="font-bold text-xl text-white tracking-tight">ChronoDesk</span>
                    </div>

                    {{-- Central message --}}
                    <div class="flex-1 flex flex-col justify-center">
                        <h1 class="text-4xl font-bold text-white leading-tight mb-4">
                            Your time,<br>beautifully<br>organized.
                        </h1>
                        <p class="text-base leading-relaxed" style="color:rgba(255,255,255,0.55);">
                            Schedule events, set reminders, and stay on top of everything that matters — all in one elegant workspace.
                        </p>

                        {{-- Feature pills --}}
                        <div class="flex flex-wrap gap-2 mt-8">
                            @foreach(['📅 Calendar Views', '🔔 Smart Reminders', '🏷️ Categories', '📋 Event Lists'] as $f)
                                <span class="px-3 py-1.5 rounded-full text-sm font-medium"
                                      style="background:rgba(255,255,255,0.1); color:rgba(255,255,255,0.75); border:1px solid rgba(255,255,255,0.12);">
                                    {{ $f }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Footer --}}
                    <p class="text-xs" style="color:rgba(255,255,255,0.3);">© {{ date('Y') }} ChronoDesk. All rights reserved.</p>
                </div>
            </div>

            {{-- ── RIGHT: Auth form panel ────────────────────── --}}
            <div class="flex-1 flex flex-col items-center justify-center px-6 py-8 overflow-y-auto" style="background:#f5f6f7;">
                {{-- Mobile logo --}}
                <div class="lg:hidden flex items-center gap-2.5 mb-8">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background:#2d1e69;">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="font-bold text-xl text-gray-900">ChronoDesk</span>
                </div>

                {{-- Form card --}}
                <div class="w-full max-w-sm">
                    <div class="bg-white rounded-3xl p-8 shadow-card">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
