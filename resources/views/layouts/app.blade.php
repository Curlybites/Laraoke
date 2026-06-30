<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laraoke - Karaoke Rooms</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen">
    <div class="flex h-screen overflow-hidden">
        <aside class="w-56 bg-[#111] border-r border-white/5 flex flex-col shrink-0 max-lg:hidden">
            <div class="p-5">
                <a href="{{ route('rooms.landing') }}" class="text-lg font-semibold bg-gradient-to-r from-green-400 to-emerald-500 bg-clip-text text-transparent">
                    Laraoke
                </a>
            </div>
            <nav class="flex-1 px-3 space-y-0.5">
                <a href="{{ route('rooms.landing') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 {{ request()->routeIs('rooms.landing') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Home
                </a>

            </nav>
            <div class="p-4 border-t border-white/5">
                <p class="text-[10px] text-white/20">Laraoke v2.0</p>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            @if (session('success'))
                <div class="mx-4 mt-4 px-3 py-2 bg-green-500/10 border border-green-500/20 rounded-lg text-green-400 text-xs">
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

    <nav class="lg:hidden fixed bottom-0 left-0 right-0 bg-[#111] border-t border-white/5 flex z-50">
        <a href="{{ route('rooms.landing') }}"
           class="flex-1 flex flex-col items-center gap-0.5 py-3 text-[10px] font-medium {{ request()->routeIs('rooms.landing') ? 'text-green-400' : 'text-white/40' }} transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Home
        </a>

    </nav>

</body>

</html>
