<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Karaoke App</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen">
    <div class="flex h-screen overflow-hidden">
        <aside class="w-56 bg-[#111] border-r border-white/5 flex flex-col shrink-0 max-lg:hidden">
            <div class="p-5">
                <a href="{{ route('player.index') }}" class="text-lg font-semibold bg-gradient-to-r from-cyan-400 to-pink-500 bg-clip-text text-transparent">
                    🎤 Karaoke
                </a>
            </div>
            <nav class="flex-1 px-3 space-y-0.5">
                <a href="{{ route('player.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 {{ request()->routeIs('player.index') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Player
                </a>
                <a href="{{ route('songs.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 {{ request()->routeIs('songs.index') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
                    Song Library
                </a>
                <button type="button" id="btn-open-import"
                        class="flex items-center gap-3 w-full px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 text-white/50 hover:text-white hover:bg-white/5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Import JSON
                </button>
            </nav>
            <div class="p-4 border-t border-white/5">
                <p class="text-[10px] text-white/20">Karaoke App v1.0</p>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            @if (session('success'))
                <div class="mx-4 mt-4 px-3 py-2 bg-emerald-500/10 border border-emerald-500/20 rounded-lg text-emerald-400 text-xs">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mx-4 mt-4 px-3 py-2 bg-red-500/10 border border-red-500/20 rounded-lg text-red-400 text-xs">
                    {{ session('error') }}
                </div>
            @endif

            <main class="flex-1 overflow-y-auto p-4 lg:p-5 pb-20 lg:pb-5">
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.import-json')

    <nav class="lg:hidden fixed bottom-0 left-0 right-0 bg-[#111] border-t border-white/5 flex z-50">
        <a href="{{ route('player.index') }}"
           class="flex-1 flex flex-col items-center gap-0.5 py-3 text-[10px] font-medium {{ request()->routeIs('player.index') ? 'text-cyan-400' : 'text-white/40' }} transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Player
        </a>
        <a href="{{ route('songs.index') }}"
           class="flex-1 flex flex-col items-center gap-0.5 py-3 text-[10px] font-medium {{ request()->routeIs('songs.index') ? 'text-cyan-400' : 'text-white/40' }} transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
            Songs
        </a>
    </nav>

</body>
</html>
